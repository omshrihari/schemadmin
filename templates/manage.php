<?php
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $this->handleDelete($table, $id);
    if ($result) {
        $_SESSION['warning'] = "Record deleted successfully!";
        header('refresh:2; url=?table=' . $table . '&page=manage');
    } else {
        $_SESSION['error'] = "Record unable to delete!";
        header('refresh:2; url=?table=' . $table . '&page=manage');
    }
}

if (isset($_POST['deactivate']) && !empty($_POST['bb'])) {
    $ids = $_POST['bb']; // Array of selected IDs
    $result = $this->handleDeactivate($table, $ids);

    if ($result) {
        $_SESSION['warning'] = "Selected records deactivated successfully!";
    } else {
        $_SESSION['error'] = "Some records could not be deactivated!";
    }
    header('refresh:2; url=?table=' . $table . '&page=manage');
    exit;
}

if (isset($_POST['activate']) && !empty($_POST['bb'])) {
    $ids = $_POST['bb']; // Array of selected IDs
    $result = $this->handleActivate($table, $ids);

    if ($result) {
        $_SESSION['warning'] = "Selected records activated successfully!";
    } else {
        $_SESSION['error'] = "Some records could not be activated!";
    }
    header('refresh:2; url=?table=' . $table . '&page=manage');
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<?php require('templates/head.php'); ?>

<body>
    <!-- begin #page-loader -->
    <div id="page-loader" class="fade show"><span class="spinner"></span></div>
    <!-- begin #page-container -->
    <div id="page-container" class="fade in page-sidebar-fixed page-header-fixed">
        <!-- begin #header -->
        <?php require('templates/header.php'); ?>
        <!-- begin #sidebar -->
        <?php require('templates/left.php'); ?>
        <!-- begin #content -->
        <div id="content" class="content">
            <!-- begin breadcrumb -->
            <ol class="breadcrumb pull-right">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="javascript:;">Manage <?= $schema['page_name'] ?></a></li>
                <li class="breadcrumb-item active"><?= $schema['page_name'] ?></li>
            </ol>
            <!-- end breadcrumb -->
            <!-- begin page-header -->
            <h1 class="page-header"><a href="javascript:;" onClick="javascript:history.go(-1)"
                    class="btn btn-l btn-icon btn-circle btn-primary" data-click="panel-remove"><i
                        class="fa fa-arrow-left"></i></a> Manage <?= $schema['page_name'] ?> </h1>
            <!-- end page-header -->
            <!-- begin row -->
            <div class="row">
                <!-- begin col-12 -->
                <div class="col-lg-12">
                    <!-- begin panel -->
                    <div class="panel panel-inverse">
                        <!-- begin panel-heading -->
                        <div class="panel-heading">
                            <div class="panel-heading-btn">
                                <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default"
                                    data-click="panel-expand"><i class="fa fa-expand"></i></a>
                                <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success"
                                    data-click="panel-reload"><i class="fa fa-refresh"></i></a>
                                <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning"
                                    data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                                <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger"
                                    data-click="panel-remove"><i class="fa fa-times"></i></a>
                            </div>
                            <h4 class="panel-title">Manage <?= $schema['page_name'] ?> </h4>
                        </div>
                        <!-- end panel-heading -->
                        <br>
                        <div class="col-lg-12">
                            <form name="myform" method="post" action="">
                                <!-- begin alert -->
                                <?php
                                $actions = $schema['actions'] ?? [];
                                $showButtons = array_intersect(['add', 'activate', 'deactivate', 'delete'], $actions);
                                ?>

                                <?php if (!empty($showButtons)): ?>
                                    <div class="alert alert-secondary fade show">
                                        <button type="button" class="close" data-dismiss="alert">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                        <div class="btn-group btn-group-justified">
                                            <?php if (in_array('add', $actions)): ?>
                                                <a href="?table=<?= $table ?>&page=add" class="btn btn-default active">
                                                    <i class="fa fa-plus"></i> Add New <?= $schema['page_name'] ?>
                                                </a>
                                            <?php endif; ?>

                                            <?php if (in_array('activate', $actions)): ?>
                                                <input type="submit" name="activate" value="activate"
                                                    class="btn btn-info btn-flat">
                                            <?php endif; ?>

                                            <?php if (in_array('deactivate', $actions)): ?>
                                                <input type="submit" name="deactivate" value="deactivate"
                                                    class="btn btn-warning btn-flat">
                                            <?php endif; ?>

                                            <?php if (in_array('delete', $actions)): ?>
                                                <input type="submit" name="Delete" value="Delete"
                                                    class="btn btn-danger btn-flat"
                                                    onclick="return confirm('Are you sure you want to delete this record?');">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- end alert -->
                                <!-- begin panel-body -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table id="data-table-responsive" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th width="1%">No</th>
                                                    <?php foreach ($schema['display'] as $display) { ?>
                                                        <th class="text-nowrap"><?= ucfirst($display) ?></th>
                                                    <?php } ?>
                                                    <?php if (in_array('edit', $schema['actions'] ?? [])): ?>
                                                        <th width="1%">Edit</th>
                                                    <?php endif; ?>
                                                    <?php if (in_array('delete', $schema['actions'] ?? [])): ?>
                                                        <th width="1%">Delete</th>
                                                    <?php endif; ?>
                                                    <th width="1%"><input type="checkbox" id="select_all" name="check">
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $count = 1;
                                                $sql = "SELECT * FROM $table ORDER BY `id` DESC";
                                                $fetch = mysqli_query($this->conn, $sql);
                                                while ($row = mysqli_fetch_array($fetch)) {
                                                    ?>
                                                    <tr class="odd gradeX">
                                                        <td width="1%" class="f-s-600 text-inverse"><?= $count++; ?></td>
                                                        <?php foreach ($schema['display'] as $display) { ?>
                                                            <td class="text-nowrap" style="font-weight:700; color:#000;">
                                                                <?php
                                                                // 1. Status Toggle Switch (priority check)
                                                                if (
                                                                    strtolower($display) === 'status' &&
                                                                    isset($schema['actions']) &&
                                                                    is_array($schema['actions']) &&
                                                                    array_key_exists('activate', $schema['actions']) &&
                                                                    array_key_exists('deactivate', $schema['actions'])
                                                                ) {
                                                                    $idField = $schema['primary_key'] ?? 'id';
                                                                    $rowId = $row[$idField];
                                                                    $statusValue = $row[$display];
                                                                    $checkboxId = "switcher_checkbox_" . $rowId;
                                                                    ?>
                                                                    <div class="switcher">
                                                                        <input type="checkbox"
                                                                            onClick="updateId('<?php echo $rowId; ?>')"
                                                                            name="<?= $checkboxId ?>" id="<?= $checkboxId ?>"
                                                                            <?= $statusValue == '1' ? 'checked' : '' ?> value="1">
                                                                        <label for="<?= $checkboxId ?>"></label>
                                                                    </div>
                                                                    <?php

                                                                    // 2. File type (image)
                                                                } elseif ($schema[$display]['type'] === 'file') {
                                                                    $imgPath = $schema[$display]['upload_path'] . $row[$display];
                                                                    echo "<img src='{$imgPath}' width='100px' />";

                                                                    // 3. Dynamic select (pull from other table)
                                                                } elseif (
                                                                    isset($schema[$display]['input']) &&
                                                                    $schema[$display]['input'] === 'select' &&
                                                                    (
                                                                        $schema[$display]['type'] === 'dynamic' ||
                                                                        (isset($schema[$display]['option_type']) && $schema[$display]['option_type'] === 'dynamic')
                                                                    )
                                                                ) {
                                                                    $foreignTable = $schema[$display]['table'] ?? $schema[$display]['option_from'];
                                                                    $optionValue = $schema[$display]['option_value'];
                                                                    $optionText = $schema[$display]['option_text'];
                                                                    $selectedId = $row[$display];

                                                                    $query = "SELECT `$optionText` FROM `$foreignTable` WHERE `$optionValue` = '$selectedId' LIMIT 1";
                                                                    $result = mysqli_query($this->conn, $query);
                                                                    $textValue = '';
                                                                    if ($result && mysqli_num_rows($result) > 0) {
                                                                        $fetched = mysqli_fetch_assoc($result);
                                                                        $textValue = $fetched[$optionText];
                                                                    }
                                                                    echo $textValue ?: '-';

                                                                    // 4. Default select (e.g. status when toggle not used)
                                                                } elseif (
                                                                    isset($schema[$display]['input']) &&
                                                                    $schema[$display]['input'] === 'select' &&
                                                                    isset($schema[$display]['options']) &&
                                                                    $schema[$display]['type'] === 'default'
                                                                ) {
                                                                    $statusValue = $row[$display];
                                                                    echo $schema[$display]['options'][$statusValue] ?? $statusValue;

                                                                    // 5. Plain text fallback
                                                                } else {
                                                                    echo strip_tags(substr($row[$display], 0, 50)) . '...';
                                                                }
                                                                ?>
                                                            </td>
                                                        <?php } ?>



                                                        <?php if (in_array('edit', $schema['actions'] ?? [])): ?>
                                                            <td><a href="?table=<?= $table ?>&page=edit&id=<?= $row['id'] ?>"
                                                                    class='label label-sm label-primary' data-toggle="tooltip"
                                                                    title="Edit"><i class="fa fa-edit"></i> Edit</a></td>
                                                        <?php endif; ?>
                                                        <?php if (in_array('delete', $schema['actions'] ?? [])): ?>
                                                            <td><a href="?table=<?= $table ?>&page=manage&action=delete&id=<?= $row['id'] ?>"
                                                                    onClick="if(confirm('Are You Sure Want To Delete This Record')){ return true;} else { return false; }"
                                                                    data-toggle="tooltip" title="Delete"
                                                                    class='label label-sm label-danger'><i
                                                                        class="fa fa-trash"></i> Delete</a></td>
                                                        <?php endif; ?>
                                                        <td width="1%"><input type="checkbox" class="checkbox"
                                                                value="<?php echo $row['id']; ?>" name="bb[]" id="bb[]">
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- end panel-body -->
                            </form>
                        </div>
                        <!-- end panel -->
                    </div>
                    <!-- end col-10 -->
                </div>
                <!-- end row -->
            </div>
            <!-- end #content -->

            <!-- begin scroll to top btn -->
            <a href="javascript:;" class="btn btn-icon btn-circle btn-success btn-scroll-to-top fade"
                data-click="scroll-top"><i class="fa fa-angle-up"></i></a>
            <!-- end scroll to top btn -->
        </div>
        <!-- end page container -->
        <?php require('templates/footer.php'); ?>

        <script>
            $(document).ready(function () {
                App.init();
                TableManageResponsive.init();
            });
        </script>
        <script type="text/javascript">
            $(document).ready(function () {
                $('#select_all').on('click', function () {
                    if (this.checked) {
                        $('.checkbox').each(function () {
                            this.checked = true;
                        });
                    } else {
                        $('.checkbox').each(function () {
                            this.checked = false;
                        });
                    }
                });
                $('.checkbox').on('click', function () {
                    if ($('.checkbox:checked').length == $('.checkbox').length) {
                        $('#select_all').prop('checked', true);
                    } else {
                        $('#select_all').prop('checked', false);
                    }
                });
            });
        </script>
</body>

</html>