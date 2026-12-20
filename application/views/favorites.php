<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorites - Acquimerge</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css">
</head>
<body>
<?php include('navbar.php'); ?>

<div class="container my-5">
    <h2 class="mb-4 text-center">My Favorites</h2>
    <div class="row" id="favoriteListings"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const favorites = JSON.parse(localStorage.getItem('favorites')) || [];
    const container = document.getElementById('favoriteListings');

    if(favorites.length === 0){
        container.innerHTML = `
            <div class="col-12 text-center">
                <p style="font-size:1.2rem;">You don't have any items in your favorites yet.</p>
                <p style="font-size:1rem;">Click the <i class="far fa-heart text-danger"></i> button on a listing to add it to your favorites.</p>
                <a href="<?php echo base_url();?>/Welcome/listings" class="btn btn-primary mt-3">Go to Listings</a>
            </div>
        `;
        return;
    }

    favorites.forEach(item => {
        const card = document.createElement('div');
        card.className = 'col-md-6 col-xl-4 mb-4';
        card.innerHTML = `
            <div class="car-card-518">
                <div class="car-image-container-836">
                    <img src="${item.image}" alt="${item.title}" style="height:100%; width:100%; object-fit:cover;">
                    <div class="premium-badge-271">Premium</div>
                    <div class="car-actions-659">
                        <button class="action-btn-421 share-btn" data-id="${item.id}" title="Share">
                            <i class="fas fa-share-alt"></i>
                        </button>
                    </div>
                </div>
                <div class="car-details-783">
                    <h3 class="car-title-192">${item.title}</h3>
                    <p class="car-location-549">
                        <i class="fas fa-map-marker-alt"></i> ${item.location}
                    </p>
                    <p class="car-specs-396">${item.category}</p>
                    <a href="/Welcome/viewlisting/${item.id}" class="btn btn-sm btn-dark mt-2">View More</a>
                </div>
            </div>
        `;
        container.appendChild(card);
    });

    // Share button functionality
    document.querySelectorAll('.share-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const url = '/Welcome/viewlisting/' + this.dataset.id;
            if (navigator.share) {
                navigator.share({ title: 'Check this listing!', url: url }).catch(console.error);
            } else {
                navigator.clipboard.writeText(url).then(() => {
                    alert('Listing URL copied to clipboard: ' + url);
                });
            }
        });
    });
});
</script>

<?php include('footer.php'); ?>
</body>
</html>
