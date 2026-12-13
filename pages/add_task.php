<?php include 'includes/bootstrap_link.php';?>
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">

        <div class="d-flex align-items-center mb-3">
            <i class="bi bi-plus-circle-fill text-primary ml-2"
               style="font-size: 24px;"></i>

            <h5 class="mb-0 font-weight-bold">
                افزودن تسک جدید
            </h5>
        </div>

        <form action="pages/create-task.php" method="POST">

            <div class="form-group">
                <label for="taskBody">
                    عنوان و توضیحات تسک
                </label>

                <textarea
                    name="body"
                    id="taskBody"
                    class="form-control"
                    rows="3"
                    placeholder="مثلاً: مطالعه فصل اول ریاضی..."
                    minlength="3"
                    maxlength="1000"
                    required
                ></textarea>

                <small class="form-text text-muted">
                    تسک خودت را با جزئیات بنویس.
                </small>
            </div>

            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-plus-lg ml-1"></i>
                ایجاد تسک
            </button>

        </form>

    </div>
</div>
<?php include 'includes/bootstrap_js.php';?>
