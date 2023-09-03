<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
</head>

<body>


  <div class="container">
    <h3 class="mt-4">Creat post</h3>
    <hr>
    <form action="new_post_db.php" method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Name post</label>
        <input type="text" class="form-control" name="name">
      </div>
      <div class="mb-3">
        <label class="form-label">Contact</label>
        <input type="text" class="form-control" name="contact">
      </div>
      <div class="mb-3">
        <label class="form-label">Image</label>
        <input type="file" class="form-control" name="image">
      </div>
      <div class="mb-3">
        <label class="form-label">Detail</label>
        <textarea class="form-control" name="detail" rows="3"></textarea>
      </div>
      <button type="submit" name="newpost" class="btn btn-primary">Post now!</button>
      <a class="btn btn-dark" href="/project/product.php">Back</a>
    </form>
  </div>


</body>

</html>