<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q3</title>
</head>
<body>

        <h1>Rectangle Area Calculation</h1>

        <?php
        function calculateArea($length, $width)
        {

            return $length * $width;
        }

        $rect_length = 15.5; 
        $rect_width = 8.0;   

        $area_result = calculateArea($rect_length, $rect_width);

        $output_string = "The area of a rectangle with a length of {$rect_length} and a width of {$rect_width} is {$area_result}";

        echo $output_string;
        ?>
    </div>

</body>
</html>