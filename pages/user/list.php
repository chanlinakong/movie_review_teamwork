<div class="container mt-4">
    <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Updated successfully
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-start mb-4">
        <h3>User List</h3>

        <div class="d-flex flex-column align-items-end gap-2">
            <a href="./?page=user/create" role="button" class="btn btn-success" style="border-radius: 50px;">
                Create User
            </a>
            
            <form method="GET" class="d-flex align-items-center gap-2">
                <input type="hidden" name="page" value="user/list">
                <label class="small fw-bold text-muted text-nowrap mb-0">Sort By:</label>
                <select name="sort" class="form-select form-select-sm shadow-sm" onchange="this.form.submit()" style="width: 160px;">
                    <option value="newest" <?= (isset($_GET['sort']) && $_GET['sort'] == 'newest') ? 'selected' : '' ?>>Newest</option>
                    <option value="name" <?= (isset($_GET['sort']) && $_GET['sort'] == 'name') ? 'selected' : '' ?>>Username (A-Z)</option>
                </select>
            </form>
        </div>
    </div>

    <table class="table table-hover border-bottom">
        <thead class="table-dark">
            <tr>
                <th>No.</th>
                <th>Photo</th>
                <th>Username</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Pass the sort parameter to your function
            $sort = $_GET['sort'] ?? 'newest';
            $userResult = getUsers($sort);

            if ($userResult) {
                $count = 1;
                while ($row = $userResult->fetch_object()) { ?>
                    <tr>
                        <td><?= $count++ ?></td>
                        <td>
                            <img src="<?= $row->photo ?? './assets/images/emptyuser.png' ?>"
                                style='width: 100px; height: 100px; object-fit: cover; border-radius: 50%;'
                                alt="User Photo">
                        </td>
                        <td><?= htmlspecialchars($row->username) ?></td>
                        <td>
                            <a href="./?page=user/update&id=<?= $row->user_id ?>" class="btn btn-sm btn-primary">Edit</a>
                            <button onclick="confirmDeleteUser(<?= $row->user_id ?>)" class="btn btn-sm btn-danger">Delete</button>
                        </td>
                    </tr>
            <?php }
            } else {
                echo "<tr><td colspan='4' class='text-center'>No users found.</td></tr>";
            } ?>
        </tbody>
    </table>
</div>
<script>
    function confirmDeleteUser(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This user and their reviews will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete user'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "./?page=user/delete&id=" + id;
            }
        })
    }
</script>