<?php
require_once 'api_client.php';
require_once 'header.php';

$api = new ApiClient();
$hairstyles = $api->getHairstyles()['data'];
$customers = $api->getCustomers()['data'];
?>

<h2>Dashboard</h2>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Hairstyles</h5>
                <p>Total: <?php echo count($hairstyles); ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Customers</h5>
                <p>Total: <?php echo count($customers); ?></p>
            </div>
        </div>
    </div>
</div>

<h3 class="mt-4">Hairstyle Gallery</h3>
<div class="row">
    <?php foreach ($hairstyles as $hairstyle): ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <img src="<?php echo htmlspecialchars($hairstyle['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($hairstyle['name']); ?>" style="height: 600px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($hairstyle['name']); ?></h5>
                <p class="card-text"><?php echo htmlspecialchars($hairstyle['description']); ?></p>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>Price:</strong> Rp <?php echo number_format($hairstyle['price'], 0, ',', '.'); ?></li>
                    <li class="list-group-item"><strong>Cut Number:</strong> <?php echo htmlspecialchars($hairstyle['cut_number']); ?></li>
                    <li class="list-group-item"><strong>Suitable Hair Types:</strong> 
                        <?php 
                        $hair_types = str_replace(['{', '}'], '', $hairstyle['suitable_hair_types']);
                        echo htmlspecialchars(str_replace(',', ', ', $hair_types)); 
                        ?>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once 'footer.php'; ?>