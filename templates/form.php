<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = mysqli_query($this->conn, "SELECT * FROM $table WHERE id = $id");
    $data = mysqli_fetch_assoc($stmt);
    $mode = 'edit';
} else {
    $mode = 'add';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    if ($mode == 'add') {
        $result = $this->handleSave($table, $schema, $_POST, $_FILES);
        if ($result) {
            $_SESSION['success'] = "Record added successfully!";
            header('refresh:2; url=?table=' . $table . '&page=manage');
        } else {
            $_SESSION['error'] = "Failed to add record!";
            header('refresh:2; url=?table=' . $table . '&page=manage');
        }
    } else {
        $result = $this->handleUpdate($table, $schema, $_POST, $_FILES, $data);
        if ($result) {
            $_SESSION['success'] = "Record updated successfully!";
            header('refresh:2; url=?table=' . $table . '&page=manage');
        } else {
            $_SESSION['error'] = "Failed to update record!";
            header('refresh:2; url=?table=' . $table . '&page=manage');
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<?php require("templates/head.php"); ?>

<body>
    <!-- begin #page-loader -->
    <div id="page-loader" class="fade show"><span class="spinner"></span></div>
    <!-- begin #page-container -->
    <div id="page-container" class="fade in page-sidebar-fixed page-header-fixed">
        <!-- begin #page-container -->
        <?php require("templates/header.php"); ?>
        <!-- begin #sidebar -->
        <?php require("templates/left.php"); ?>
        <!-- begin #content -->
        <div id="content" class="content">
            <!-- begin breadcrumb -->
            <ol class="breadcrumb pull-right">
                <li class="breadcrumb-item"><a href="index.php"><i class="fa fa-home"></i></a></li>
                <li class="breadcrumb-item active"><?= ucfirst($mode) ?> <?= $schema['page_name'] ?></li>
            </ol>
            <!-- end breadcrumb -->
            <!-- begin page-header -->
            <h1 class="page-header"><a href="javascript:;" onClick="javascript:history.go(-1)" class="btn btn-l btn-icon btn-circle btn-primary" data-click="panel-remove"><i class="fa fa-arrow-left"></i></a> Manage <?= $schema['page_name'] ?></h1>
            <!-- begin row -->
            <div class="row">
                <!-- begin col-10 -->
                <div class="col-lg-12">
                    <!-- begin panel -->
                    <div class="panel panel-inverse">
                        <!-- begin panel-heading -->
                        <div class="panel-heading">
                            <div class="panel-heading-btn">
                                <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
                                <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
                                <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                                <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
                            </div>
                            <h4 class="panel-title"><?= ucfirst($mode) ?> <?= $schema['page_name'] ?></h4>
                        </div>
                        <!-- begin panel-body -->
                        <div class="panel-body">
                            <form role="form" method="POST" enctype="multipart/form-data">
                                <div class="box-body">

                                    <?php foreach ($schema as $field => $props): ?>
                                        <?php
                                        if (in_array($field, ['page', 'display', 'actions', 'page_name'])) continue;

                                        $value = isset($data[$field]) ? htmlspecialchars($data[$field]) : '';
                                        $label = $props['label'] ?? ucfirst($field);
                                        $placeholder = $props['placeholder'] ?? '';
                                        $required = !empty($props['required']) ? 'required' : '';
                                        $type = $props['type'] ?? 'text';
                                        $inputType = $props['input'] ?? 'input';
                                        ?>

                                        <div class="form-group mb-3">

                                            <?php if ($mode === 'edit'): ?>
                                                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                                            <?php endif; ?>

                                            <label for="<?= $field ?>"><?= $label ?></label>

                                            <?php if ($inputType === 'input'): ?>
                                                <?php if ($type === 'file'): ?>
                                                    <input type="file" name="<?= $field ?>" class="form-control" id="<?= $field ?>" <?php if (empty($value) && $mode === 'add'){ echo $required;} ?>>
                                                    <?php if (!empty($value) && $mode === 'edit'): ?>
                                                        <br><img src="<?= $props['upload_path'] ?><?= $value ?>" width="100" alt="<?= $field ?>">
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <input
                                                        type="<?= $type ?>"
                                                        name="<?= $field ?>"
                                                        class="form-control"
                                                        id="<?= $field ?>"
                                                        value="<?= $value ?>"
                                                        placeholder="<?= $placeholder ?>"
                                                        <?= $required ?>>
                                                <?php endif; ?>

                                            <?php elseif ($inputType === 'textarea'): ?>
                                                <textarea
                                                    name="<?= $field ?>"
                                                    class="form-control"
                                                    id="<?= $field ?>"
                                                    placeholder="<?= $placeholder ?>"
                                                    <?= $required ?>><?= $value ?></textarea>

                                            <?php elseif ($inputType === 'select'): ?>
                                                <?php
                                                $isMultiple = isset($props['type']) && $props['type'] === 'multiple';
                                                $isDynamic =
                                                    (isset($props['option_type']) && $props['option_type'] === 'dynamic') ||
                                                    (isset($props['type']) && $props['type'] === 'dynamic');

                                                $selectName = $isMultiple ? $field . '[]' : $field;
                                                $selectedValues = $data[$field] ?? ($isMultiple ? [] : '');
                                                if ($isMultiple && !is_array($selectedValues)) {
                                                    $selectedValues = explode(',', $selectedValues); // comma-separated in DB
                                                }

                                                // Determine select2 class based on whether it's dynamic or multiple
                                                $selectClass = 'form-control';
                                                if ($isMultiple) {
                                                    $selectClass .= ' js-example-basic-multiple';
                                                } elseif ($isDynamic) {
                                                    $selectClass .= ' js-example-basic-single';
                                                }
                                                ?>
                                                <select name="<?= $selectName ?>"
                                                    class="<?= $selectClass ?>"
                                                    <?= $isMultiple ? 'multiple' : '' ?>
                                                    <?= $required ?>>

                                                    <?php
                                                    if ($isDynamic) {
                                                        $table = $props['option_from'] ?? $props['table'];
                                                        $query = "SELECT * FROM `$table`";
                                                        $result = mysqli_query($this->conn, $query);

                                                        echo "<option disabled>Select from below options</option>";
                                                        while ($row = mysqli_fetch_assoc($result)) {
                                                            $optionValue = $row[$props['option_value']];
                                                            $optionText = $row[$props['option_text']];

                                                            $isSelected = $isMultiple
                                                                ? (in_array($optionValue, $selectedValues) ? 'selected' : '')
                                                                : ($selectedValues == $optionValue ? 'selected' : '');

                                                            echo "<option value='$optionValue' $isSelected>$optionText</option>";
                                                        }
                                                    } else {
                                                        foreach ($props['options'] as $optionValue => $optionLabel) {
                                                            $isSelected = $selectedValues == $optionValue ? 'selected' : '';
                                                            echo "<option value='$optionValue' $isSelected>$optionLabel</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            <?php endif; ?>



                                        </div>

                                    <?php endforeach; ?>

                                    <!-- <div class="form-group">
                                        <input type="radio" value="1" id="optionsRadios3" name="status" checked>
                                        <label for="optionsRadios3">Active</label>
                                        <input type="radio" value="0" id="optionsRadios4" name="status">
                                        <label for="optionsRadios4">Inactive</label>
                                    </div> -->

                                </div>
                                <!-- /.box-body -->

                                <div class="box-footer">
                                    <button type="submit" name="submit" class="btn btn-primary">Click To Submit Data</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- begin scroll to top btn -->
        <a href="javascript:;" class="btn btn-icon btn-circle btn-success btn-scroll-to-top fade" data-click="scroll-top"><i class="fa fa-angle-up"></i></a>
        <!-- end scroll to top btn -->
    </div>
    <!-- end page container -->
    <?php require("templates/footer.php"); ?>
    <script src="assets/tinymce/js/tinymce/tinymce.min.js"></script>
<script>
    $(document).ready(function () {
        App.init();
        initSample();

        <?php foreach ($schema as $field => $props):
            if (in_array($field, ['page', 'display', 'actions', 'page_name'])) continue;
            $inputType = $props['input'] ?? 'input';

            if ($inputType === 'textarea' && $props['type'] === 'editor') { ?>
                tinymce.init({
                    selector: '#<?= $field ?>',
                    height: 300,
                    plugins: 'lists link image table code',
                    toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image | code',
                    relative_urls: false,
                    remove_script_host: false,
                    document_base_url: '/',
                    images_upload_url: 'assets/ckeditor/samples/get_imagelink.php', // You can keep the same PHP upload handler
                    setup: function (editor) {
                        editor.on('change', function () {
                            tinymce.triggerSave(); // Ensure content is synced to textarea
                        });
                    }
                });
        <?php } elseif ($inputType === 'input' && isset($props['slug_from']) && $props['is_slug'] === true) { ?>
                $('#<?= $props['slug_from'] ?>').on('input', function () {
                    $('#<?= $field ?>').val($(this).val());
                });
        <?php } elseif ($inputType === 'select' && $props['type'] === 'multiple') { ?>
                $('.js-example-basic-multiple').select2();
        <?php }
        endforeach; ?>
    });
</script>

</body>

</html>