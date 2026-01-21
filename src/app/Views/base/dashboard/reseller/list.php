<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Resellers</h3>
                <div class="card-options">
                    <a href="<?= base_url('u/add_reseller') ?>" class="btn btn-primary btn-sm">
                        <i class="fe fe-plus"></i> Add Reseller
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
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($resellers)): ?>
                                <?php foreach ($resellers as $reseller): ?>
                                    <tr>
                                        <td><?= $reseller->id ?></td>
                                        <td><?= $reseller->username ?></td>
                                        <td><?= $reseller->email ?></td>
                                        <td><?= $reseller->created_at ?></td>
                                        <td>
                                            <a href="<?= base_url('u/reseller_packages/' . $reseller->id) ?>" class="btn btn-sm btn-info">
                                                <i class="fe fe-package"></i> Manage Packages
                                            </a>
                                            <form style="display:inline !important;" action="<?= base_url('u/do_delete_reseller') ?>" method="post" onsubmit="return confirm('Are you sure you want to delete this reseller?');">
                                                <input type="hidden" name="reseller_id" value="<?= $reseller->id ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fe fe-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No resellers found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
