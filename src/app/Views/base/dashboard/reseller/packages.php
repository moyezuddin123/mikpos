<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Assign Packages to <?= $reseller->username ?></h3>
            </div>
            <div class="card-body">
                <?php
                $session = session();
                $errors = $session->getFlashdata('error');
                if($errors != null): ?>
                    <div class="alert alert-danger" role="alert">
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true">×</button>
                        <i class="fa fa-frown-o me-2" aria-hidden="true"></i>
                        <?php foreach($errors as $err){ echo $err; } ?>
                    </div>
                <?php endif ?>

                <?php
                $session = session();
                $success = $session->getFlashdata('success');
                if($success != null): ?>
                    <div class="alert alert-success" role="alert">
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true">×</button>
                        <i class="fa fa-smile-o me-2" aria-hidden="true"></i>
                        <?php foreach($success as $suc){ echo $suc; } ?>
                    </div>
                <?php endif ?>

                <h4>Assigned Packages</h4>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Package Name</th>
                                <th>Type</th>
                                <th>Profile</th>
                                <th>Admin Price</th>
                                <th>Reseller Price</th>
                                <th>Validity (Days)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($assigned_packages)): ?>
                                <?php foreach ($assigned_packages as $pkg): ?>
                                    <tr>
                                        <td><?= $pkg->package_name ?></td>
                                        <td><?= ucfirst($pkg->package_type) ?></td>
                                        <td><?= $pkg->profile_name ?></td>
                                        <td><?= number_format($pkg->admin_price, 2) ?></td>
                                        <td><?= number_format($pkg->reseller_price, 2) ?></td>
                                        <td><?= $pkg->validity_days ?></td>
                                        <td>
                                            <form style="display:inline !important;" action="<?= base_url('u/do_remove_reseller_package') ?>" method="post" onsubmit="return confirm('Remove this package?');">
                                                <input type="hidden" name="reseller_id" value="<?= $reseller_id ?>">
                                                <input type="hidden" name="package_id" value="<?= $pkg->package_id ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fe fe-trash"></i> Remove
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">No packages assigned</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <hr>

                <h4>Assign New Package</h4>
                <form action="<?= base_url('u/do_assign_package') ?>" method="post">
                    <input type="hidden" name="reseller_id" value="<?= $reseller_id ?>">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="package_id">Select Package</label>
                                <select class="form-control" id="package_id" name="package_id" required>
                                    <option value="">-- Select Package --</option>
                                    <?php foreach ($all_packages as $pkg): ?>
                                        <option value="<?= $pkg->id ?>">
                                            <?= $pkg->package_name ?> (<?= ucfirst($pkg->package_type) ?>) - <?= number_format($pkg->price, 2) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="reseller_price">Reseller Price</label>
                                <input type="number" step="0.01" class="form-control" id="reseller_price" name="reseller_price" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary form-control">Assign</button>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="mt-3">
                    <a href="<?= base_url('u/resellers') ?>" class="btn btn-secondary">Back to Resellers</a>
                </div>
            </div>
        </div>
    </div>
</div>
