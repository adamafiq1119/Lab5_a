<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
</head>
<body>

    <h1>My Personal Details</h1>

    <?php
    $name = "ADAM AFIQ";
    $matric_number = "CI240074";
    $course = "BIW";
    $year_of_study = 2;
    $address = "MEDAN BALI EMAS, TRONOH, PERAK";

    ?>

    <table>
        <tbody>
            <tr>
                <td>Name</td>
                <td><?php echo $name; ?></td>
            </tr>
            <tr>
                <td>Matric Number</td>
                <td><?php echo $matric_number; ?></td>
            </tr>
            <tr>
                <td>Course</td>
                <td><?php echo $course; ?></td>
            </tr>
            <tr>
                <td>Year of Study</td>
                <td><?php echo $year_of_study; ?></td>
            </tr>
            <tr>
                <td>Address</td>
                <td><?php echo $address; ?></td>
            </tr>
        </tbody>
    </table>

</body>
</html>