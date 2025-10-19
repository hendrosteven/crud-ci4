<h2>Posts</h2>
<?php if (session()->get('user')): ?>
  <a href="/logout">Logout</a> | <a href="/posts/create">Add Post</a>
<?php else: ?>
  <a href="/login">Login</a>
<?php endif; ?>

<ul>
<?php foreach ($posts as $p): ?>
  <li>
    <b><?php echo $p['title']?></b><br>
    <?php echo $p['content']?><br>
    <?php if (session()->get('user')): ?>
      <a href="/posts/edit/<?php echo $p['id']?>">Edit</a> |
      <a href="/posts/delete/<?php echo $p['id']?>">Delete</a>
    <?php endif; ?>
  </li>
<?php endforeach; ?>
</ul>
