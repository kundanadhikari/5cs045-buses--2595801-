<?php
require_once 'connect.php';

// CREATE BUS
if (isset($_POST['add_bus'])) {

    $busName = $_POST['busName'];
    $seats = $_POST['seats'];
    $cityID = $_POST['cityID'];

    $sql = "INSERT INTO buses
            (busName,  seat, cityID)
            VALUES (:busName,  :seats, :cityID)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':busName' => $busName,
        ':seats' => $seats,
        ':cityID' => $cityID
    ]);

    header("Location: index.php");
    exit();
}

// DELETE STUDENT
if (isset($_POST['delete_student'])) {

    $studentID = $_POST['studentID'];

    $sql = "DELETE FROM students
            WHERE studentID = :studentID";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':studentID' => $studentID
    ]);

    header("Location: index.php");
    exit();
}

// READ Buses USING INNER JOIN
$sql = "SELECT buses.*, buses.busName
        FROM buses
        INNER JOIN buses
        ON  buses.cityID = buses.cityID";

$stmt = $pdo->query($sql);

$buses = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>

<head>

    <title>BUS</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<h1>Buses</h1>


<!-- CREATE BUs -->

<h2>Add bus</h2>

<form method="POST">

    <label>Bus Name:</label>

    <input type="text" name="busName" required>
   
    <label>Seats:</label>

    <input type="seats" name="seats" required>


    <label>City:</label>

    <select name="cityID" required>

        <?php foreach ($courses as $course): ?>

            <option value="<?= htmlspecialchars($course['cityID']) ?>">

                <?= htmlspecialchars($course['busName']) ?>

            </option>

        <?php endforeach; ?>

    </select>


    <button type="submit" name="add_bus">

        Add Bus

    </button>

</form>


<!-- UPDATE BUS FORM -->

<?php if ($editbus): ?>

    <h2>Edit bus</h2>

    <form method="POST">

        <input type="hidden" name="cityID"
               value="<?= htmlspecialchars($editcity['cityID']) ?>">


        <label>bus Name:</label>

        <input type="text" name="busName"
               value="<?= htmlspecialchars($editbus['busName']) ?>" required>


        <label>seats:</label>

        <input type="text" name="seats"
               value="<?= htmlspecialchars($editbus['seats']) ?>" required>


        <label>Email:</label>

        <input type="email" name="email"
               value="<?= htmlspecialchars($editStudent['email']) ?>" required>


        <label>Cities:</label>

        <select name="cityID" required>

            <?php foreach ($cities as $city): ?>

                <option value="<?= htmlspecialchars($city['cityID']) ?>"
                    <?= $course['cityID'] == $editbus['cityID'] ? 'selected' : '' ?>>

                    <?= htmlspecialchars($city['cityName']) ?>

                </option>

            <?php endforeach; ?>

        </select>


        <button type="submit" name="update_buses">

            Update buses

        </button>

        <a href="index.php">Cancel</a>

    </form>

<?php endif; ?>


<!-- READ BUSES-->

<h2>Bus Records</h2>

<div class="container">

    <?php foreach ($buses as $bus): ?>

        <div class="card">

            <p>

                <strong>bus ID:</strong>

                <?= htmlspecialchars($bus['busID']) ?>

            </p>


            <p>

                <strong>bus Name:</strong>

                <?= htmlspecialchars($bus ['busName']) ?>

            </p>


            <p>

                <strong>seats:</strong>

                <?= htmlspecialchars($bus['seats']) ?>

            </p>

              <p>

                <strong>City:</strong>

                <?= htmlspecialchars($bus['cityName']) ?>

            </p>


            <!-- EDIT BUTTON -->

            <a href="index.php?edit=<?= urlencode($bus['busID']) ?>">

                Edit

            </a>


            <!-- DELETE bus -->

            <form method="POST"
                  onsubmit="return confirm('Delete this bus?');">

                <input type="hidden" name="busID"
                       value="<?= htmlspecialchars($bus['busID']) ?>">

                <button type="submit" name="delete_bus">

                    Delete

                </button>

            </form>

        </div>

    <?php endforeach; ?>

</div>


</body>

</html>
