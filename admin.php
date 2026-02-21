<?php include("includes/header.php"); ?>

<div class="section">
<h2>Admin Dashboard</h2>

<h3>Post New Blog</h3>

<?php
if(isset($_POST['post'])){
$content = $_POST['content'];
file_put_contents("data/blog.txt",$content."\n",FILE_APPEND);
echo "<p>Blog Posted.</p>";
}
?>

<form method="POST">
<textarea name="content" placeholder="Write blog content..." required></textarea>
<button type="submit" name="post" class="btn">Publish</button>
</form>

<hr>

<h3>Client Messages</h3>

<?php
$file="data/messages.txt";
if(file_exists($file)){
$messages=file($file);
foreach($messages as $msg){
echo "<div class='card'>$msg</div>";
}
}else{
echo "<p>No messages yet.</p>";
}
?>

</div>

<?php include("includes/footer.php"); ?>