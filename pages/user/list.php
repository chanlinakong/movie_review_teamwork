<div class="container">
    <div class="d-flex justify-content-between">
        <h3>User List</h3>
        <a href="./?page=user/create" role="button" class="btn btn-success">Create User</a>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Photo</th>
                <th>Name</th>
                <th>Actions</th>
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
                            class="rounded img-thumbnail" style="max-width: 70px;" alt="User Photo">
                    </td>
                    <td><?php echo $data[$i]->username ?></td>
                    <td>
                        <a href="./?page=user/update&id=<?php echo $data[$i]->user_id ?>" class="btn btn-sm btn-primary">Edit</a>
                        <a href="./?page=user/delete&id=<?php echo $data[$i]->user_id ?>"
                            class="btn btn-sm btn-danger">Delete</a>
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