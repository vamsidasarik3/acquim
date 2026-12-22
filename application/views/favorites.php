<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Saved Opportunities &mdash; AcquiMerge&reg;</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo base_url('home/assets/css/style.css'); ?>">
</head>
<body>
<?php include('navbar.php'); ?>

<div class="amf-page-hero">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo base_url('index'); ?>">Home</a></li>
        <li class="breadcrumb-item active">Saved Opportunities</li>
      </ol>
    </nav>
    <h1>Saved Opportunities</h1>
    <p>Quickly revisit businesses, mergers, and investment deals you have bookmarked.</p>
  </div>
</div>

<div class="container pb-5">
  <div class="row g-4" id="favoriteListings"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var favorites = [];
  try { favorites = JSON.parse(localStorage.getItem('favorites')) || []; } catch (e) {}
  var container = document.getElementById('favoriteListings');

  function esc(str) {
    return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  function render() {
    if (!favorites.length) {
      container.innerHTML =
        '<div class="col-12"><div class="amf-empty">' +
        '<i class="fa-regular fa-bookmark"></i>' +
        '<h5>No Saved Opportunities Yet</h5>' +
        '<p class="text-muted mb-3">Click the bookmark icon on any opportunity card to save it here.</p>' +
        '<a href="<?php echo base_url("Welcome/pagelisting/1"); ?>" class="amf-btn amf-btn-gold">Explore Opportunities</a>' +
        '</div></div>';
      return;
    }

    container.innerHTML = favorites.map(function(item) {
      var img = item.image || '<?php echo base_url("home/assets/img/theme/cat-acquisition.jpg"); ?>';
      var detailUrl = '<?php echo base_url("Welcome/viewlisting/"); ?>' + encodeURIComponent(item.id);
      return '<div class="col-md-6 col-xl-4">' +
        '<article class="amf-opp-card">' +
          '<div class="amf-opp-media">' +
            '<a href="' + detailUrl + '"><img src="' + esc(img) + '" alt="' + esc(item.title) + '"></a>' +
            '<span class="amf-opp-badge">' + esc(item.category || 'Opportunity') + '</span>' +
            '<button type="button" class="amf-opp-bookmark is-saved js-remove-fav" data-id="' + esc(item.id) + '" title="Remove from Saved">' +
              '<i class="fa-solid fa-bookmark"></i>' +
            '</button>' +
          '</div>' +
          '<div class="amf-opp-body">' +
            '<h3 class="amf-opp-title">' + esc(item.title) + '</h3>' +
            '<div class="amf-opp-meta"><span><i class="fa-solid fa-location-dot"></i>' + esc(item.location || 'India') + '</span></div>' +
            '<div class="amf-opp-footer">' +
              '<button type="button" class="amf-btn amf-btn-outline-navy js-share-fav" data-url="' + detailUrl + '" style="padding:7px 12px;font-size:12.5px;"><i class="fa-solid fa-share-nodes"></i> Share</button>' +
              '<a href="' + detailUrl + '" class="amf-btn amf-btn-outline-gold" style="padding:7px 14px;font-size:13px;">View Details <i class="fa-solid fa-arrow-right"></i></a>' +
            '</div>' +
          '</div>' +
        '</article>' +
      '</div>';
    }).join('');

    container.querySelectorAll('.js-remove-fav').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var id = this.getAttribute('data-id');
        favorites = favorites.filter(function(x) { return String(x.id) !== String(id); });
        localStorage.setItem('favorites', JSON.stringify(favorites));
        render();
      });
    });

    container.querySelectorAll('.js-share-fav').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var url = this.getAttribute('data-url');
        if (navigator.share) { navigator.share({ title: 'AcquiMerge Opportunity', url: url }).catch(function(){}); }
        else if (navigator.clipboard) { navigator.clipboard.writeText(url).then(function(){ alert('Link copied to clipboard!'); }); }
      });
    });
  }

  render();
});
</script>

<?php include('footer.php'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
