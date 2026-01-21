<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Packages</h3>
                <div class="card-options">
                    <a href="<?= base_url('u/add_package') ?>" class="btn btn-primary btn-sm">
                        <i class="fe fe-plus"></i> Add Package
                    </a>
                </div>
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

                <div class="table-responsive">
                    <table class="table table-bordered text-nowrap border-bottom">
                        <thead>
                            <tr>
                                <th>Package Name</th>
                                <th>Type</th>
                                <th>Profile</th>
                                <th>Price</th>
                                <th>Validity (Days)</th>
                                <th>Status</th>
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
                                        <td><?= number_format($pkg->price, 2) ?></td>
                                        <td><?= $pkg->validity_days ?></td>
                                        <td>
                                            <span class="badge badge-<?= $pkg->status == 'active' ? 'success' : 'danger' ?>">
                                                <?= ucfirst($pkg->status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form style="display:inline !important;" action="<?= base_url('u/do_delete_package') ?>" method="post" onsubmit="return confirm('Are you sure you want to delete this package?');">
                                                <input type="hidden" name="package_id" value="<?= $pkg->id ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fe fe-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">No packages found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
