<?php
require_once 'api_client.php';
require_once 'header.php';

// Inisialisasi variabel
$api = new ApiClient();
$message = '';
$hairstyle = [];
$hairTypeOptions = ['lurus', 'ombak', 'keriting', 'kribo'];

// Validasi ID dari GET parameter
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: hairstyles.php?error=Invalid+hairstyle+ID');
    exit();
}

$hairstyleId = (int)$_GET['id'];

// Ambil data hairstyle dari API
try {
    $response = $api->getHairstyle($hairstyleId);
    
    if (!isset($response['data']) || empty($response['data'])) {
        throw new Exception('Hairstyle data not found');
    }
    
    $hairstyle = $response['data'];
    
    // Konversi suitable_hair_types dari string PostgreSQL array ke array PHP
    if (isset($hairstyle['suitable_hair_types'])) {
        $hairstyle['suitable_hair_types'] = str_replace(['{','}'], '', $hairstyle['suitable_hair_types']);
        $hairstyle['suitable_hair_types'] = explode(',', $hairstyle['suitable_hair_types']);
    } else {
        $hairstyle['suitable_hair_types'] = [];
    }
} catch (Exception $e) {
    $message = 'Error loading hairstyle: ' . $e->getMessage();
    header('Location: hairstyles.php?error=' . urlencode($message));
    exit();
}

// Proses form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validasi CSRF token (harus diimplementasikan)
        // if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        //     throw new Exception('Invalid CSRF token');
        // }
        
        // Validasi ID
        $postId = (int)($_POST['id'] ?? 0);
        if ($postId !== $hairstyleId) {
            throw new Exception('Hairstyle ID mismatch');
        }

        // Bersihkan dan validasi input
        $data = [
            'id' => $postId,
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'price' => (float)($_POST['price'] ?? 0),
            'cut_number' => (int)($_POST['cut_number'] ?? 0),
            'suitable_hair_types' => $_POST['hair_types'] ?? [],
            'image_url' => trim($_POST['image_url'] ?? '')
        ];

        // Validasi data
        if (empty($data['name'])) {
            throw new Exception('Name is required');
        }
        
        if (empty($data['description'])) {
            throw new Exception('Description is required');
        }
        
        if ($data['price'] <= 0) {
            throw new Exception('Price must be greater than 0');
        }
        
        if ($data['cut_number'] < 0 || $data['cut_number'] > 4) {
            throw new Exception('Cut number must be between 0 and 4');
        }
        
        if (empty($data['image_url'])) {
            throw new Exception('Image URL is required');
        }
        
        if (!filter_var($data['image_url'], FILTER_VALIDATE_URL)) {
            throw new Exception('Invalid image URL format');
        }

        // Format hair types untuk PostgreSQL array
        $data['suitable_hair_types'] = '{' . implode(',', $data['suitable_hair_types']) . '}';

        // Update hairstyle melalui API
        $result = $api->updateHairstyle($data);
        
        if (!$result) {
            throw new Exception('Failed to update hairstyle');
        }
        
        // Redirect dengan pesan sukses
        header('Location: hairstyles.php?message=Hairstyle+updated+successfully');
        exit();
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
    }
}
?>

<h2>Edit Hairstyle</h2>

<?php if (!empty($message)): ?>
<div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<form method="POST" class="mb-4">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($hairstyle['id'] ?? ''); ?>">
    <!-- Tambahkan CSRF token -->
    <!-- <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>"> -->
    
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" 
                   value="<?php echo htmlspecialchars($hairstyle['name'] ?? ''); ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Description</label>
            <input type="text" name="description" class="form-control" 
                   value="<?php echo htmlspecialchars($hairstyle['description'] ?? ''); ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Price</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" step="0.01" min="0.01" name="price" class="form-control" 
                       value="<?php echo htmlspecialchars($hairstyle['price'] ?? ''); ?>" required>
            </div>
        </div>
        <div class="col-md-4">
            <label class="form-label">Cut Number</label>
            <select name="cut_number" class="form-select" required>
                <?php for ($i = 0; $i <= 4; $i++): ?>
                <option value="<?php echo $i; ?>" 
                    <?php if (($hairstyle['cut_number'] ?? 0) == $i) echo 'selected'; ?>>
                    Cut <?php echo $i; ?>
                </option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-12">
            <label class="form-label">Suitable Hair Types:</label>
            <div class="d-flex flex-wrap">
                <?php foreach ($hairTypeOptions as $type): ?>
                <div class="form-check me-3">
                    <input class="form-check-input" type="checkbox" name="hair_types[]" 
                           value="<?php echo $type; ?>" id="hair_<?php echo $type; ?>"
                           <?php if (in_array($type, $hairstyle['suitable_hair_types'] ?? [])) echo 'checked'; ?>>
                    <label class="form-check-label" for="hair_<?php echo $type; ?>">
                        <?php echo ucfirst($type); ?>
                    </label>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-md-8">
            <label class="form-label">Image URL</label>
            <input type="url" name="image_url" class="form-control" 
                   value="<?php echo htmlspecialchars($hairstyle['image_url'] ?? ''); ?>" required>
        </div>
        <div class="col-md-12 mt-3">
            <button type="submit" class="btn btn-primary">Update Hairstyle</button>
            <a href="hairstyles.php" class="btn btn-secondary">Cancel</a>
        </div>
    </div>
</form>

<?php require_once 'footer.php'; ?>