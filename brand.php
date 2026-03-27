<?php
$conn = new mysqli("localhost", "root", "", "group_management");

// CREATE TABLE
$conn->query("CREATE TABLE IF NOT EXISTS brands (
    brand_id INT AUTO_INCREMENT PRIMARY KEY,
    brand_name VARCHAR(50),
    chain_id INT,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

// ADD BRAND
$msg = "";
if (isset($_POST['add'])) {
    $name = $_POST['brand_name'];
    $chain = $_POST['chain_id'];

    if ($name == "") {
        $msg = "Brand name required";
    } else {
        $conn->query("INSERT INTO brands (brand_name, chain_id) VALUES ('$name','$chain')");
        header("Location: brand.php");
    }
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("UPDATE brands SET is_active=0 WHERE brand_id=$id");
    header("Location: brand.php");
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['brand_name'];
    $chain = $_POST['chain_id'];

    $conn->query("UPDATE brands SET brand_name='$name', chain_id='$chain' WHERE brand_id=$id");
    header("Location: brand.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Brands</title>
<style>
body { font-family: Arial; background:#f4f4f4; }
.container { width:85%; margin:auto; background:white; padding:20px; }
input, select { padding:8px; margin:5px; }
button { padding:8px; }
</style>
</head>
<body>

<div class="container">
<h2>Manage Brands</h2>

<form method="POST">
    <input type="text" name="brand_name" placeholder="Brand Name">

    <select name="chain_id">
        <option value="">Select Company</option>
        <?php
        $chains = $conn->query("SELECT * FROM chains WHERE is_active=1");
        while ($c = $chains->fetch_assoc()) {
            echo "<option value='{$c['chain_id']}'>{$c['company_name']}</option>";
        }
        ?>
    </select>

    <button name="add">Add Brand</button>
</form>

<p style="color:red;"><?php echo $msg; ?></p>

<hr>

<form method="GET">
    <select name="filter_chain">
        <option value="">Filter by Company</option>
        <?php
        $chains = $conn->query("SELECT * FROM chains WHERE is_active=1");
        while ($c = $chains->fetch_assoc()) {
            echo "<option value='{$c['chain_id']}'>{$c['company_name']}</option>";
        }
        ?>
    </select>

    <select name="filter_group">
        <option value="">Filter by Group</option>
        <?php
        $groups = $conn->query("SELECT * FROM groups WHERE is_active=1");
        while ($g = $groups->fetch_assoc()) {
            echo "<option value='{$g['group_id']}'>{$g['group_name']}</option>";
        }
        ?>
    </select>

    <button>Filter</button>
</form>

<table border="1" width="100%">
<tr>
<th>ID</th>
<th>Group</th>
<th>Company</th>
<th>Brand</th>
<th>Edit</th>
<th>Delete</th>
</tr>

<?php
$where = "";

if (!empty($_GET['filter_chain'])) {
    $where .= " AND b.chain_id=".$_GET['filter_chain'];
}
if (!empty($_GET['filter_group'])) {
    $where .= " AND g.group_id=".$_GET['filter_group'];
}

$query = "
SELECT b.*, c.company_name, g.group_name, c.group_id
FROM brands b
JOIN chains c ON b.chain_id = c.chain_id
JOIN groups g ON c.group_id = g.group_id
WHERE b.is_active=1 $where
";

$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
?>

<tr>
<td><?php echo $row['brand_id']; ?></td>
<td><?php echo $row['group_name']; ?></td>
<td><?php echo $row['company_name']; ?></td>

<td>
<form method="POST">
<input type="hidden" name="id" value="<?php echo $row['brand_id']; ?>">
<input type="text" name="brand_name" value="<?php echo $row['brand_name']; ?>">
</td>

<td>
<select name="chain_id">
<?php
$chains = $conn->query("SELECT * FROM chains WHERE is_active=1");
while ($c = $chains->fetch_assoc()) {
    $selected = ($c['chain_id'] == $row['chain_id']) ? "selected" : "";
    echo "<option value='{$c['chain_id']}' $selected>{$c['company_name']}</option>";
}
?>
</select>
<button name="update">Update</button>
</form>
</td>

<td>
<a href="?delete=<?php echo $row['brand_id']; ?>">
<button>Delete</button>
</a>
</td>
</tr>

<?php } ?>
</table>

</div>
</body>
</html>