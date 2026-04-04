<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>User List</h3>
        <a href="./?page=user/create" role="button" class="btn btn-success" style="border-radius: 50px;">Create User</a>
    </div>
    <table class="table table-hover border-bottom">
        <thead class="table-dark">
            <tr>
                <th>No.</th>
                <th>Photo</th>
                <th>Name</th>
                <th >Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $user = getUsers();
            $data = [];
            while ($row = $user->fetch_object()) {
                $data[] = $row;
            }
            $num = count($data);
            for ($i = 0; $i < $num; $i++) { ?>
                <tr>
                    <td><?php echo ($i + 1) ?></td>
                    <td>
                        <img src="<?php echo $data[$i]->photo ?? './assets/images/emptyuser.png' ?>"
                            style='width: 100px; height: 100px; 
                            object-fit: cover; border-radius: 50%;'
                            alt="User Photo">
                    </td>
                    </td>
                    <td><?php echo $data[$i]->username ?></td>
                    <td>
                        <a href="./?page=user/update&id=<?php echo $data[$i]->user_id ?>" class="btn btn-sm btn-primary">Edit</a>
                        <button onclick="confirmDeleteUser(<?php echo $data[$i]->user_id ?>)" class="btn btn-sm btn-danger">
                            Delete
                        </button>
                    </td>
                </tr>

            <?php
            }
            ?>
        </tbody>

    </table>
    <?php
    // $user = getUsers();
    // $count = 1;
    // while ($row = $user->fetch_object()) {
    //     echo "
    //     <tr>
    //         <td>$count</td>
    //         <td>
    //             <img src='" . ($row->photo ?? './assets/images/emptyuser.png') ."'class='rounded img-thumbnail' style='max-width: 70px;'
    //                 alt='User Photo'>
    //         </td>
    //         <td>$row->username</td>
    //         <td>
    //             <a href='./?page=user/create' role='button' class='btn btn-sm btn-primary'>Edit</a>
    //             <a href='./?page=user/create' role='button' class='btn btn-sm btn-danger'>Delete</a>
    //         </td>
    //     </tr>
    //     ";
    // }
    ?>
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