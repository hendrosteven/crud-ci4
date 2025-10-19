<h2>Edit Post</h2>
<form method="post" action="/posts/update/<?php echo $post['id']?>">
  <input type="text" name="title" value="<?php echo $post['title']?>"><br>
  <textarea name="content"><?php echo $post['content']?></textarea><br>
  <button type="submit">Update</button>
</form>
