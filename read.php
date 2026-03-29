<?php

if (isset($_POST['submit'])) {
    try {
        require "common.php";
        require_once 'src/DBconnect.php';
        $sql = "SELECT * FROM users WHERE location = :location";
        $location = $_POST['location'];
        $statement = $connection->prepare($sql);
        $statement->bindParam(':location', $location, PDO::PARAM_STR);
        $statement->execute();
        $result = $statement->fetchAll();
    } catch(PDOException $error) {
        echo $sql . "<br>" . $error->getMessage();
    }
}

require "templates/header.php";

if (isset($_POST['submit'])) {
    if ($result && $statement->rowCount() > 0) {
?>

<h2>Results</h2>
 <table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th class="col">ID</th>
            <th class="col">First Name</th>
            <th class="col">Last Name</th>
            <th class="col">Email Address</th>
            <th class="col">Age</th>
            <th class="col">Location</th>
            <th class="col">Date</th>
        </tr>
    </thead>
    
    <tbody>
        <?php foreach ($result as $row) { ?>
        <tr>
            <td><?php echo escape($row["id"]); ?></td>
            <td><?php echo escape($row["firstname"]); ?></td>
            <td><?php echo escape($row["lastname"]); ?></td>
            <td><?php echo escape($row["email"]); ?></td>
            <td><?php echo escape($row["age"]); ?></td>
            <td><?php echo escape($row["location"]); ?></td>
            <td><?php echo escape($row["date"]); ?> </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

 <?php } else { ?>
        > No results found for <?php echo escape($_POST['location']); ?>.
 <?php }
} ?>

<h3 class="mt-3">Find user based on location</h3>
<form class="mt-2" method="post">
    <input type="text" id="location" name="location" placeholder="Enter location">
    <input class="btn btn-primary" type="submit" name="submit" value="View Results">
</form>

<a class="home" href="index.php">Back to home</a>

<?php require "templates/footer.php"; ?>