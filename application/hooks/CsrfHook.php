<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Global CSRF injection hook for HTML forms, jQuery AJAX, and fetch() requests.
 */
class CsrfHook
{
    public function inject()
    {
        if (!class_exists('CI_Controller', FALSE)) {
            $OUT =& load_class('Output', 'core');
            $OUT->_display();
            return;
        }

        $CI =& get_instance();
        if (!is_object($CI) || !isset($CI->output, $CI->security, $CI->config)) {
            $OUT =& load_class('Output', 'core');
            $OUT->_display();
            return;
        }

        $output = $CI->output->get_output();

        if (!$CI->config->item('csrf_protection')) {
            $CI->output->_display($output);
            return;
        }

        foreach (headers_list() as $hdr) {
            if (stripos($hdr, 'Content-Type:') === 0 && stripos($hdr, 'text/html') === FALSE) {
                $CI->output->_display($output);
                return;
            }
        }

        $trimmed = ltrim((string) $output);
        if ($trimmed === '' || $trimmed[0] === '{' || $trimmed[0] === '[') {
            $CI->output->_display($output);
            return;
        }

        $tokenName  = (string) $CI->security->get_csrf_token_name();
        $cookieName = (string) $CI->config->item('csrf_cookie_name');
        $tokenHash  = (string) $CI->security->get_csrf_hash();

        if ($tokenName === '' || $tokenHash === '') {
            $CI->output->_display($output);
            return;
        }

        $escapedName = htmlspecialchars($tokenName, ENT_QUOTES, 'UTF-8');
        $escapedHash = htmlspecialchars($tokenHash, ENT_QUOTES, 'UTF-8');
        $hiddenInput = '<input type="hidden" name="' . $escapedName . '" value="' . $escapedHash . '">';

        // Inject hidden CSRF token into every HTML POST form that does not already contain one.
        $output = preg_replace_callback(
            '/(<form\b[^>]*\bmethod\s*=\s*["\']?post\b[^>]*>)(.*?)(<\/form>)/is',
            function ($m) use ($tokenName, $hiddenInput) {
                $open  = $m[1];
                $inner = $m[2];
                $close = $m[3];
                if (preg_match('/name\s*=\s*["\']?' . preg_quote($tokenName, '/') . '["\']?/i', $inner)) {
                    return $m[0];
                }
                return $open . "\n" . $hiddenInput . $inner . $close;
            },
            $output
        );

        $jsConfig = json_encode(array(
            'name'   => $tokenName,
            'cookie' => $cookieName,
            'hash'   => $tokenHash,
        ));

        $script = <<<HTML
<script data-am-csrf="1">
(function(){
  var cfg = {$jsConfig};
  function getToken(){
    var prefix = cfg.cookie + '=';
    var parts = document.cookie ? document.cookie.split(';') : [];
    for (var i = 0; i < parts.length; i++) {
      var c = parts[i].trim();
      if (c.indexOf(prefix) === 0) {
        return decodeURIComponent(c.substring(prefix.length));
      }
    }
    return cfg.hash;
  }
  document.addEventListener('submit', function(e){
    var form = e.target;
    if (!form || !form.tagName || form.tagName.toUpperCase() !== 'FORM') return;
    if (((form.getAttribute('method') || 'GET') + '').toUpperCase() !== 'POST') return;
    var tok = getToken();
    var inp = form.querySelector('input[name="' + cfg.name + '"]');
    if (!inp) {
      inp = document.createElement('input');
      inp.type = 'hidden';
      inp.name = cfg.name;
      form.appendChild(inp);
    }
    inp.value = tok;
  }, true);
  function hookJQuery(){
    if (!window.jQuery || window.__amCsrfJqHooked) return;
    window.__amCsrfJqHooked = true;
    window.jQuery.ajaxPrefilter(function(options){
      var method = (options.type || options.method || 'GET').toUpperCase();
      if (method === 'GET' || method === 'HEAD' || method === 'OPTIONS') return;
      var tok = getToken();
      if (options.data instanceof FormData) {
        if (!options.data.has(cfg.name)) options.data.append(cfg.name, tok);
      } else if (typeof options.data === 'string') {
        if (options.data.indexOf(encodeURIComponent(cfg.name) + '=') === -1 && options.data.indexOf(cfg.name + '=') === -1) {
          options.data += (options.data ? '&' : '') + encodeURIComponent(cfg.name) + '=' + encodeURIComponent(tok);
        }
      } else if (options.data && typeof options.data === 'object') {
        if (!(cfg.name in options.data)) options.data[cfg.name] = tok;
      } else {
        options.data = encodeURIComponent(cfg.name) + '=' + encodeURIComponent(tok);
      }
    });
  }
  hookJQuery();
  document.addEventListener('DOMContentLoaded', hookJQuery);
  if (window.fetch && !window.__amCsrfFetchHooked) {
    window.__amCsrfFetchHooked = true;
    var origFetch = window.fetch;
    window.fetch = function(resource, init){
      init = init || {};
      var method = (init.method || (resource && resource.method) || 'GET').toUpperCase();
      if (method !== 'GET' && method !== 'HEAD' && method !== 'OPTIONS') {
        var urlStr = (typeof resource === 'string') ? resource : (resource && resource.url ? resource.url : '');
        var sameOrigin = !urlStr || urlStr.indexOf('http') !== 0 || urlStr.indexOf(window.location.origin) === 0;
        if (sameOrigin) {
          var tok = getToken();
          if (init.body instanceof FormData) {
            if (!init.body.has(cfg.name)) init.body.append(cfg.name, tok);
          } else if (init.body instanceof URLSearchParams) {
            if (!init.body.has(cfg.name)) init.body.set(cfg.name, tok);
          } else if (typeof init.body === 'string') {
            if (init.body.indexOf(cfg.name + '=') === -1 && init.body.trim().charAt(0) !== '{') {
              init.body += (init.body ? '&' : '') + encodeURIComponent(cfg.name) + '=' + encodeURIComponent(tok);
            }
          } else if (!init.body) {
            init.body = new URLSearchParams([[cfg.name, tok]]);
          }
        }
      }
      return origFetch.call(this, resource, init);
    };
  }
})();
</script>
HTML;

        if (stripos($output, '</body>') !== FALSE) {
            $output = preg_replace('/<\/body>/i', $script . "\n</body>", $output, 1);
        } elseif (stripos($output, '<form') !== FALSE) {
            $output .= "\n" . $script;
        }

        $CI->output->_display($output);
    }
}
