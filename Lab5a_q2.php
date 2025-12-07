<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q2</title>
</head>
<body>

    <h1>Student</h1>

    <?php
    $student =
    [
        [
            'name' => 'Alice',
            'program' => 'BIP',
            'age' => 21
        ],
        [
            'name' => 'Bob',
            'program' => 'BIS',
            'age' => 20   
        ],
        [
            'name' => 'Raju',
            'program' => 'BIT',
            'age' => 22
        ]
    ];

    ?>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Program</th>
                <th>Age</th>

            </tr>
        </thead>
        <tbody>
           <?php
           foreach($student as $record)
           {
            echo"<tr>";

            echo"<td>" . $record['name']."</td>";
            echo"<td>" . $record['program']."</td>";
            echo"<td>" . $record['age']."</td>";

            echo"</tr>";
           }
           ?>
        </tbody>
    </table>

</body>
</html>