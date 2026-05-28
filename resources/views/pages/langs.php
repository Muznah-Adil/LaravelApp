<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
</head>
<body>

<ul>
<?php
$items = ['PHP', 'JavaScript', 'Python', 'Java', 'HTML/CSS'];
foreach ($items as $item):
    echo "<li>$item</li>";
endforeach;
?>
</ul>

</body>
</html>
