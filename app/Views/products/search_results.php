<?php foreach($products as $p): 
    $attr = json_decode($p['attributes'], true);
?>
<tr>
    <td><?= $p['id'] ?></td>
    <td><?= $p['name'] ?></td>
    <td>
        Brand: <?= $attr['brand'] ?><br>
        RAM: <?= $attr['ram'] ?><br>
        Storage: <?= $attr['storage'] ?>
    </td>
    <td>
        <a href="/product/edit/<?= $p['id'] ?>">Edit</a> |
        <a href="/product/delete/<?= $p['id'] ?>" onclick="return confirm('Delete this product?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
