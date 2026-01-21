<div class="row">
    <div class="col-sm-12 col-md-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Assigned Packages</h5>
                <h2><?= count($packages) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-sm-12 col-md-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Unused Vouchers</h5>
                <h2><?= $unused_count ?></h2>
            </div>
        </div>
    </div>
    <div class="col-sm-12 col-md-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Sold Vouchers</h5>
                <h2><?= $sold_count ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">My Packages</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Package Name</th>
                                <th>Type</th>
                                <th>Profile</th>
                                <th>My Price</th>
                                <th>Validity</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($packages)): ?>
                                <?php foreach ($packages as $pkg): ?>
                                    <tr>
                                        <td><?= $pkg->package_name ?></td>
                                        <td><?= ucfirst($pkg->package_type) ?></td>
                                        <td><?= $pkg->profile_name ?></td>
                                        <td><?= number_format($pkg->reseller_price, 2) ?></td>
                                        <td><?= $pkg->validity_days ?> days</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="showGenerateForm(<?= $pkg->package_id ?>, '<?= $pkg->package_name ?>')">
                                                <i class="fe fe-plus"></i> Generate Vouchers
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">No packages assigned. Contact admin to assign packages.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Generate Vouchers Modal -->
<div class="modal fade" id="generateModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Generate Vouchers</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="generateForm" action="<?= base_url('r/do_generate_vouchers') ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="package_id" id="package_id">
                    <input type="hidden" name="router_id" value="<?= $_SESSION['router_id'] ?? '' ?>">
                    <div class="form-group">
                        <label>Package: <span id="package_name_display"></span></label>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Number of Vouchers</label>
                        <input type="number" class="form-control" name="quantity" id="quantity" min="1" max="100" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Generate</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showGenerateForm(packageId, packageName) {
    document.getElementById('package_id').value = packageId;
    document.getElementById('package_name_display').textContent = packageName;
    var modal = new bootstrap.Modal(document.getElementById('generateModal'));
    modal.show();
}
</script>
