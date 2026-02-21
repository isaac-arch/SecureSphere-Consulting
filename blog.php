<?php include("includes/header.php"); ?>

<div class="section">
<h2>Cybersecurity Insights</h2>

<?php
$blogFile = "data/blog.txt";
if(file_exists($blogFile)){
$posts = file($blogFile);
foreach($posts as $post){
echo "<div class='card'>$post</div>";
}
}else{
echo "<p>No blog posts yet.</p>";
}
?>

</div>

<?php include("includes/footer.php"); ?>