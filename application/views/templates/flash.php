<?php if ($this->session->flashdata('sukses')): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= html_escape($this->session->flashdata('sukses')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show"><?= html_escape($this->session->flashdata('error')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if (validation_errors()): ?>
    <div class="alert alert-danger"><?= validation_errors('<div>', '</div>') ?></div>
<?php endif; ?>
