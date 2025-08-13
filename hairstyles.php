<?php
require_once 'api_client.php';
require_once 'header.php';

$api = new ApiClient();

// Handle messages from redirects
if (isset($_GET['message'])) {
    echo '<div class="alert alert-success">' . htmlspecialchars($_GET['message']) . '</div>';
}
if (isset($_GET['error'])) {
    echo '<div class="alert alert-danger">' . htmlspecialchars($_GET['error']) . '</div>';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $data = [
            'name' => trim($_POST['name']),
            'description' => trim($_POST['description']),
            'price' => (float)$_POST['price'],
            'cut_number' => (int)$_POST['cut_number'],
            'suitable_hair_types' => $_POST['hair_types'] ?? [],
            'image_url' => trim($_POST['image_url'])
        ];

        // Basic validation
        if (empty($data['name']) || empty($data['description']) || empty($data['image_url'])) {
            throw new Exception('All fields are required');
        }

        if ($data['price'] <= 0) {
            throw new Exception('Price must be greater than 0');
        }

        // Format hair types for PostgreSQL array
        $data['suitable_hair_types'] = '{' . implode(',', $data['suitable_hair_types']) . '}';

        $result = $api->createHairstyle($data);
        if ($result['status'] >= 200 && $result['status'] < 300) {
            header('Location: hairstyles.php?message=Hairstyle+added+successfully');
            exit();
        } else {
            throw new Exception('Failed to add hairstyle');
        }
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
        echo '<div class="alert alert-danger">' . htmlspecialchars($message) . '</div>';
    }
}

// Get hairstyles data
try {
    $response = $api->getHairstyles();
    $hairstyles = isset($response['data']) ? $response['data'] : [];
} catch (Exception $e) {
    $hairstyles = [];
    echo '<div class="alert alert-danger">Error loading hairstyles: ' . htmlspecialchars($e->getMessage()) . '</div>';
}

$hairTypeOptions = ['lurus', 'ombak', 'keriting', 'kribo'];
?>

<h2>Hairstyles</h2>

<!-- Add Hairstyle Form -->
<form method="POST" class="mb-4">
    <div class="row g-3">
        <div class="col-md-3">
            <input type="text" name="name" class="form-control" placeholder="Name" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="description" class="form-control" placeholder="Description" required>
        </div>
        <div class="col-md-2">
            <input type="number" step="0.01" min="0.01" name="price" class="form-control" placeholder="Price" required>
        </div>
        <div class="col-md-2">
            <select name="cut_number" class="form-select" required>
                <?php for ($i = 0; $i <= 4; $i++): ?>
                <option value="<?php echo $i; ?>">Cut <?php echo $i; ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label>Suitable Hair Types:</label>
            <div class="d-flex flex-wrap">
                <?php foreach ($hairTypeOptions as $type): ?>
                <div class="form-check me-3">
                    <input class="form-check-input" type="checkbox" name="hair_types[]" 
                           value="<?php echo $type; ?>" id="hair_<?php echo $type; ?>">
                    <label class="form-check-label" for="hair_<?php echo $type; ?>">
                        <?php echo ucfirst($type); ?>
                    </label>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-md-6">
            <input type="text" name="image_url" class="form-control" placeholder="Image URL" required>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Add</button>
        </div>
    </div>
</form>

<!-- Hairstyles Table -->
<?php if (!empty($hairstyles)): ?>
<div class="table-responsive">
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Cut #</th>
                <th>Hair Types</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($hairstyles as $style): 
                $hairTypes = str_replace(['{','}'], '', $style['suitable_hair_types'] ?? '');
                $hairTypesArray = explode(',', $hairTypes);
            ?>
            <tr>
                <td>
                    <?php if (!empty($style['image_url'])): ?>
                    <img src="<?php echo htmlspecialchars($style['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($style['name']); ?>"
                         style="width: 80px; height: 80px; object-fit: cover;">
                    <?php else: ?>
                    <span class="text-muted">No image</span>
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($style['name'] ?? 'N/A'); ?></td>
                <td><?php echo htmlspecialchars($style['description'] ?? 'No description'); ?></td>
                <td>Rp <?php echo number_format($style['price'] ?? 0, 0, ',', '.'); ?></td>
                <td><?php echo htmlspecialchars($style['cut_number'] ?? '0'); ?></td>
                <td>
                    <?php foreach ($hairTypesArray as $type): ?>
                    <span class="badge bg-secondary me-1"><?php echo ucfirst(trim($type)); ?></span>
                    <?php endforeach; ?>
                </td>
                <td>
                    <a href="edit_hairstyle.php?id=<?php echo $style['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <form method="POST" action="delete_hairstyle.php" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $style['id']; ?>">
                        <button type="submit" class="btn btn-sm btn-danger" 
                                onclick="return confirm('Are you sure you want to delete this hairstyle?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php else: ?>
<div class="alert alert-info">No hairstyles found</div>
<?php endif; ?>

<?php require_once 'footer.php'; ?>