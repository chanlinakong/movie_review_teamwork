<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>User Reviews</h3>

    <form method="GET" class="d-flex align-items-center gap-2">
      <input type="hidden" name="page" value="admin_site/review_list">
      <label class="small fw-bold text-muted text-nowrap mb-0">Sort By:</label>
      <select name="sort" class="form-select form-select-sm shadow-sm" onchange="this.form.submit()" style="width: 160px;">
        <option value="latest" <?= (isset($_GET['sort']) && $_GET['sort'] == 'latest') ? 'selected' : '' ?>>Recently Added</option>
        <option value="movie" <?= (isset($_GET['sort']) && $_GET['sort'] == 'movie') ? 'selected' : '' ?>>Movie Title</option>
        <option value="rating" <?= (isset($_GET['sort']) && $_GET['sort'] == 'rating') ? 'selected' : '' ?>>Highest Rated</option>
      </select>
    </form>
  </div>

  <table class="table table-hover align-middle shadow-sm border">
    <thead class="table-dark">
      <tr>
        <th>No.</th>
        <th>Poster</th>
        <th>Movie</th>
        <th>User</th>
        <th>Rating</th>
        <th>Review</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sort_method = $_GET['sort'] ?? 'latest';
      $reviews = getAdminReviews($sort_method);
      $count = 1;

      if ($reviews && $reviews->num_rows > 0):
        while ($row = $reviews->fetch_object()):
      ?>
          <tr>
            <td><?= $count++ ?></td>
            <td>
              <img src="./assets/movie_images/<?= basename($row->poster) ?>"
                style="width:50px; height:75px; object-fit:cover;" class="rounded border">
            </td>
            <td class="fw-bold"><?= htmlspecialchars($row->title) ?></td>
            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row->username) ?></span></td>
            <td>
              <div class="text-warning text-nowrap">
                <?php
                echo str_repeat('★', $row->rating) . str_repeat('☆', 5 - $row->rating);
                ?>
                <span class="text-muted small ms-1">(<?= $row->rating ?>)</span>
              </div>
            </td>
            <td style="max-width: 300px;">
              <div class="small text-muted">
                <?php if (strlen($row->review_text) > 100): ?>
                  <span id="short-<?= $row->review_id ?>">
                    <?= htmlspecialchars(substr($row->review_text, 0, 100)) ?>...
                    <a href="javascript:void(0)" onclick="toggleReview(<?= $row->review_id ?>)" class="text-primary text-decoration-none">Read More</a>
                  </span>
                  <span id="full-<?= $row->review_id ?>" style="display: none;">
                    <?= htmlspecialchars($row->review_text) ?>
                    <br><a href="javascript:void(0)" onclick="toggleReview(<?= $row->review_id ?>)" class="text-primary text-decoration-none">Show Less</a>
                  </span>
                <?php else: ?>
                  <?= htmlspecialchars($row->review_text) ?>
                <?php endif; ?>
              </div>
            </td>
            <td>
              <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $row->review_id ?>)">
                Delete
              </button>
            </td>
          </tr>
        <?php endwhile;
      else: ?>
        <tr>
          <td colspan="7" class="text-center py-5 text-muted">No reviews found matching this criteria.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<script>
  function confirmDelete(id) {
    Swal.fire({
      title: 'Are you sure?',
      text: "This review will be permanently deleted!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        // Updated path to match your folder structure
        window.location.href = "./?page=admin_site/delete_review&id=" + id;
      }
    })
  }
  function toggleReview(id) {
    const shortText = document.getElementById('short-' + id);
    const fullText = document.getElementById('full-' + id);
    
    if (shortText.style.display === 'none') {
        shortText.style.display = 'inline';
        fullText.style.display = 'none';
    } else {
        shortText.style.display = 'none';
        fullText.style.display = 'inline';
    }
}
</script>