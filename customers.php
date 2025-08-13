<?php
require_once 'api_client.php';
require_once 'header.php';

$api = new ApiClient();
$message = '';

// Get hairstyles for the preferred style dropdown
try {
    $hairstylesResponse = $api->getHairstyles();
    $hairstyles = isset($hairstylesResponse['data']) ? $hairstylesResponse['data'] : [];
} catch (Exception $e) {
    $hairstyles = [];
    $message = 'Error loading hairstyles: ' . $e->getMessage();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['delete'])) {
            // Handle delete operation
            if (!empty($_POST['id'])) {
                $result = $api->deleteCustomer($_POST['id']);
                $message = $result ? 'Customer deleted successfully!' : 'Failed to delete customer';
            }
        } else {
            // Handle create operation
            $data = [
                'name' => trim($_POST['name']),
                'phone' => trim($_POST['phone']),
                'hair_type' => $_POST['hair_type'],
                'preferred_style_id' => !empty($_POST['preferred_style_id']) ? (int)$_POST['preferred_style_id'] : null,
                'notes' => trim($_POST['notes'])
            ];
            
            // Basic validation
            if (empty($data['name']) || empty($data['phone'])) {
                throw new Exception('Name and phone are required fields');
            }

            $result = $api->createCustomer($data);
            $message = $result ? 'Customer added successfully!' : 'Failed to add customer';
        }
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
    }
}

// Get customers data with error handling
try {
    $response = $api->getCustomers();
    $customers = isset($response['data']) ? $response['data'] : [];
} catch (Exception $e) {
    $customers = [];
    $message = 'Error loading customers: ' . $e->getMessage();
}
?>

<h2>Customers</h2>

<!-- Display message if any -->
<?php if (!empty($message)): ?>
<div class="alert alert-<?php echo strpos($message, 'Error') !== false ? 'danger' : 'success'; ?>">
    <?php echo htmlspecialchars($message); ?>
</div>
<?php endif; ?>

<!-- Add Customer Form -->
<form method="POST" class="mb-4">
    <div class="row g-3">
        <div class="col-md-3">
            <input type="text" name="name" class="form-control" placeholder="Name" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="phone" class="form-control" placeholder="Phone" required>
        </div>
        <div class="col-md-2">
            <select name="hair_type" class="form-select" required>
                <option value="lurus">Lurus</option>
                <option value="ombak">Ombak</option>
                <option value="keriting">Keriting</option>
                <option value="kribo">Kribo</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="preferred_style_id" class="form-select">
                <option value="">No Preference</option>
                <?php foreach ($hairstyles as $hairstyle): ?>
                <option value="<?php echo $hairstyle['id']; ?>">
                    <?php echo htmlspecialchars($hairstyle['name']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <input type="text" name="notes" class="form-control" placeholder="Notes">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Add</button>
        </div>
    </div>
</form>

<!-- Customers Table -->
<?php if (!empty($customers)): ?>
<div class="table-responsive">
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Hair Type</th>
                <th>Preferred Style</th>
                <th>Notes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $customer): 
                $preferredStyleName = '';
                foreach ($hairstyles as $hairstyle) {
                    if ($hairstyle['id'] == ($customer['preferred_style_id'] ?? null)) {
                        $preferredStyleName = $hairstyle['name'];
                        break;
                    }
                }
            ?>
            <tr>
                <td><?php echo htmlspecialchars($customer['name'] ?? 'N/A'); ?></td>
                <td><?php echo htmlspecialchars($customer['phone'] ?? ''); ?></td>
                <td><?php echo ucfirst($customer['hair_type'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($preferredStyleName); ?></td>
                <td><?php echo htmlspecialchars($customer['notes'] ?? ''); ?></td>
                <td>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?')">
                        <input type="hidden" name="id" value="<?php echo $customer['id'] ?? ''; ?>">
                        <input type="hidden" name="delete" value="1">
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php else: ?>
<div class="alert alert-info">No customers found</div>
<?php endif; ?>

<?php require_once 'footer.php'; ?>