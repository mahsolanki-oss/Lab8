<?php
$title = "Client Form";
require_once './includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <h1 class="text-center mb-4">Client Information Form</h1>

        <form method="post" action="receive.php">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <input type="text" class="form-control" id="address" name="address" required>
            </div>

            <div class="row mb-3">
                <div class="col-md-5">
                    <label for="city" class="form-label">City</label>
                    <input type="text" class="form-control" id="city" name="city" required>
                </div>

                <div class="col-md-4">
                    <label for="province" class="form-label">Province</label>
                    <select class="form-select" id="province" name="province" required>
                        <option value="" disabled selected>Choose...</option>
                        <option value="Alberta">Alberta</option>
                        <option value="British Columbia">British Columbia</option>
                        <option value="Manitoba">Manitoba</option>
                        <option value="New Brunswick">New Brunswick</option>
                        <option value="Newfoundland and Labrador">Newfoundland and Labrador</option>
                        <option value="Northwest Territories">Northwest Territories</option>
                        <option value="Nova Scotia">Nova Scotia</option>
                        <option value="Nunavut">Nunavut</option>
                        <option value="Ontario">Ontario</option>
                        <option value="Prince Edward Island">Prince Edward Island</option>
                        <option value="Quebec">Quebec</option>
                        <option value="Saskatchewan">Saskatchewan</option>
                        <option value="Yukon">Yukon</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="postal_code" class="form-label">Area Code</label>
                    <input type="text" class="form-control" id="postal_code" name="postal_code" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>

        <div class="mt-5">
            <a href="viewrecords.php" class="btn btn-info w-100">View Records</a>
        </div>

        <div class="mt-3">
            <form method="post" action="delete.php">
                <div class="row g-0">
                    <div class="col-md-2">
                        <input type="number" class="form-control bg-success-subtle" name="client_id" placeholder="Primary Key" required>
                    </div>
                    <div class="col-md-10">
                        <button type="submit" class="btn btn-danger w-100 rounded-0 rounded-end">
                            To delete a record, click this button
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
require_once './includes/footer.php';
?>