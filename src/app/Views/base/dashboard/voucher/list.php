<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Vouchers</h3>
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
                                <th>Voucher Code</th>
                                <th>Type</th>
                                <th>Username</th>
                                <th>Profile</th>
                                <th>Price</th>
                                <th>Validity</th>
                                <th>Status</th>
                                <th>Reseller</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($vouchers)): ?>
                                <?php foreach ($vouchers as $voucher): ?>
                                    <tr>
                                        <td><?= $voucher->voucher_code ?></td>
                                        <td><?= ucfirst($voucher->voucher_type) ?></td>
                                        <td><?= $voucher->username ?></td>
                                        <td><?= $voucher->profile ?></td>
                                        <td><?= number_format($voucher->price, 2) ?></td>
                                        <td><?= $voucher->validity_days ?> days</td>
                                        <td>
                                            <span class="badge badge-<?php 
                                                echo $voucher->status == 'unused' ? 'info' : 
                                                     ($voucher->status == 'active' ? 'success' : 
                                                     ($voucher->status == 'sold' ? 'warning' : 'danger'));
                                            ?>">
                                                <?= ucfirst($voucher->status) ?>
                                            </span>
                                        </td>
                                        <td><?= $voucher->reseller_id ? 'Reseller #' . $voucher->reseller_id : 'Admin' ?></td>
                                        <td><?= $voucher->created_at ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center">No vouchers found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
