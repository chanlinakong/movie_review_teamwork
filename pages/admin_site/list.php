<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-start mb-4">
    <h3 class="mb-0">Movie List</h3>

    <div class="d-flex flex-column align-items-end gap-2">
      <a href="./?page=admin_site/create" class="btn btn-success" style="border-radius: 50px; padding-left: 20px; padding-right: 20px;">
        Add New
      </a>

      <form method="GET" class="d-flex align-items-center gap-2">
        <input type="hidden" name="page" value="admin_site/list">
        <label class="small fw-bold text-muted text-nowrap mb-0">Sort By:</label>
        <select name="sort" class="form-select form-select-sm shadow-sm" onchange="this.form.submit()" style="width: 160px;">
          <option value="latest" <?= (isset($_GET['sort']) && $_GET['sort'] == 'latest') ? 'selected' : '' ?>>Recently Added</option>
          <option value="title" <?= (isset($_GET['sort']) && $_GET['sort'] == 'title') ? 'selected' : '' ?>>Movie Title (A-Z)</option>
        </select>
      </form>
    </div>
  </div>

  <table class="table table-hover align-middle shadow-sm border">
    <thead class="table-dark">
      <tr>
        <th>No.</th>
        <th>Poster</th>
        <th>Title</th>
        <th>Actions</th>
      </tr>
    </thead>

    <tbody>
      <?php
      $sort_method = $_GET['sort'] ?? 'latest';
      $movies = getMovielist($sort_method);
      $count = 1;

while ($row = $movies->fetch_object()) {
    // We use $row->poster directly because the DB already contains the path
    echo "<tr>
        <td>$count</td>
        <td>
            <img src='{$row->poster}' 
                 style='width:120px; height:180px; object-fit:cover; border: 1px solid #ddd;'
                 onerror=\"this.src='./assets/images/emptyposter1.jpg'\">
        </td>
        <td><strong>$row->title</strong></td>
        <td>
            <a href='./?page=admin_site/update&id=$row->movie_id' class='btn btn-primary btn-sm px-3'>Edit</a>
            <button onclick='confirmDeleteMovie($row->movie_id)' class='btn btn-danger btn-sm px-3'>
                Delete
            </button>
        </td>
    </tr>";
    $count++;
}
      ?>
    </tbody>
  </table>
</div>
<script>
function confirmDeleteMovie(id) {
    Swal.fire({
        title: 'Delete Movie?',
        text: "All reviews for this movie will also be removed!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "./?page=admin_site/delete&id=" + id;
        }
    })
}
</script>