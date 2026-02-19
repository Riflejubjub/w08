<?php
include "config.php";

$sql = "SELECT * FROM conference_topics";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Conference Topics</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 p-10">

<h1 class="text-3xl font-bold mb-5">หัวข้อการประชุมวิชาการ</h1>

<div class="grid gap-4">

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="bg-white p-5 rounded shadow">

<h2 class="text-xl font-bold">
<?php echo $row['topic_name']; ?>
</h2>

<p class="text-gray-600">
<?php echo $row['topic_description']; ?>
</p>

</div>

<?php } ?>

</div>

</body>
</html>
