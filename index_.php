<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Service Connect - Select Category</title>
</head>
<body>

    <h2>Select a Service Category</h2>
    <form method="post" action="">
        <label>Main Category:</label>
        <select name="category" id="category" onchange="this.form.submit()">
            <option value="">-- Select Category --</option>
            <?php
            $result = $conn->query("SELECT * FROM categories");
            while ($row = $result->fetch_assoc()) {
                $selected = (isset($_POST['category']) && $_POST['category'] == $row['id']) ? "selected" : "";
                echo "<option value='{$row['id']}' $selected>{$row['name']}</option>";
            }
            ?>
        </select>
    </form>

    <?php
    if (isset($_POST['category'])) {
        $cat_id = $_POST['category'];
        $sub_result = $conn->query("SELECT * FROM subcategories WHERE category_id = $cat_id");
        echo "<h3>Subcategories:</h3><ul>";
        while ($sub = $sub_result->fetch_assoc()) {
            echo "<li>" . $sub['name'] . "</li>";
        }
        echo "</ul>";
    }
    ?>

</body>
</html>
