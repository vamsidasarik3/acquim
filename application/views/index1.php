  <ul class="navbar0004" style="overflow:scroll;height: 29rem;">
    <?php
    if (!empty($taxlist)) {
        foreach ($taxlist as $getdata) { ?>
            <li class="tab-link0004 tab-link-css-design subcategory-item" 
                data-subid="<?= $getdata['id']; ?>">
                <?= (!empty($getdata['subcategory_name']) ? $getdata['subcategory_name'] : 'none'); ?>
            </li>
    <?php }
    } ?>
</ul>

                  </div>
                  <div class="col-md-8 col-xl-8 col-lg-8">
                    <div style=" overflow-y: scroll; height: 29rem; ">
                      <div id="tab1" class="tab-content0004  container-fluid" >
                         <div class="row" >
                           <div id="subsubcategory-container" class="tab-content0004 container-fluid">
                                                     <div class="col-md-6 col-xl-6 col-lg-6">

            <ul id="subsubcategory-list" class="cssforpaddingsubsubheading">
            </ul>

            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $(document).on('mouseenter', '.subcategory-item', function () {
            var sub_id = $(this).data("subid");

            $.ajax({
                url: "https://krystalfashionjewellery.in/clikkonn_web/Welcome/getSubSubcategory",
                method: "POST",
                data: { sub_id: sub_id },
                dataType: "json",
                success: function (response) {
                    var subsubcategoryList = $("#subsubcategory-list");
                    subsubcategoryList.empty(); // Purana data clear karein

                    if (response.length > 0) {
                       $.each(response, function (index, item) {
    subsubcategoryList.append("<li>" + item.name + "</li>");
    subsubcategoryList.find("li").last().fadeIn(500);
});

                    } else {
                        subsubcategoryList.append("<li>No sub-subcategories found</li>");
                    }
                },
                error: function (xhr, status, error) {
                    console.log("AJAX Error:", error);
                }
            });
        });
    });
</script>