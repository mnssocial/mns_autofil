<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel_s">
                    <div class="panel-body">
                        <h4 class="no-margin font-bold">
                            <i class="fa fa-magic"></i>
                            <?= _l('mns_autofill_settings'); ?>
                        </h4>
                        <hr class="hr-panel-heading" />

                        <?= form_open(admin_url('mns_autofill/settings')); ?>

                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i>
                            <?= _l('mns_autofill_description'); ?>
                        </div>

                        <h5 class="font-bold mbot15"><?= _l('mns_autofill_general_settings'); ?></h5>

                        <div class="form-group">
                            <div class="checkbox checkbox-primary">
                                <input type="checkbox" name="mns_autofill_enable_cnpj" id="mns_autofill_enable_cnpj" value="1" <?= $settings['enable_cnpj'] === '1' ? 'checked' : ''; ?>>
                                <label for="mns_autofill_enable_cnpj">
                                    <?= _l('mns_autofill_enable_cnpj'); ?>
                                </label>
                            </div>
                            <p class="text-muted mleft25"><?= _l('mns_autofill_enable_cnpj_help'); ?></p>
                        </div>

                        <div class="form-group">
                            <div class="checkbox checkbox-primary">
                                <input type="checkbox" name="mns_autofill_enable_cep" id="mns_autofill_enable_cep" value="1" <?= $settings['enable_cep'] === '1' ? 'checked' : ''; ?>>
                                <label for="mns_autofill_enable_cep">
                                    <?= _l('mns_autofill_enable_cep'); ?>
                                </label>
                            </div>
                            <p class="text-muted mleft25"><?= _l('mns_autofill_enable_cep_help'); ?></p>
                        </div>

                        <hr />

                        <h5 class="font-bold mbot15"><?= _l('mns_autofill_behavior_settings'); ?></h5>

                        <div class="form-group">
                            <div class="checkbox checkbox-primary">
                                <input type="checkbox" name="mns_autofill_auto_fill_on_blur" id="mns_autofill_auto_fill_on_blur" value="1" <?= $settings['auto_fill_on_blur'] === '1' ? 'checked' : ''; ?>>
                                <label for="mns_autofill_auto_fill_on_blur">
                                    <?= _l('mns_autofill_auto_fill_on_blur'); ?>
                                </label>
                            </div>
                            <p class="text-muted mleft25"><?= _l('mns_autofill_auto_fill_on_blur_help'); ?></p>
                        </div>

                        <div class="form-group">
                            <div class="checkbox checkbox-primary">
                                <input type="checkbox" name="mns_autofill_show_loading" id="mns_autofill_show_loading" value="1" <?= $settings['show_loading'] === '1' ? 'checked' : ''; ?>>
                                <label for="mns_autofill_show_loading">
                                    <?= _l('mns_autofill_show_loading'); ?>
                                </label>
                            </div>
                            <p class="text-muted mleft25"><?= _l('mns_autofill_show_loading_help'); ?></p>
                        </div>

                        <hr />

                        <h5 class="font-bold mbot15"><?= _l('mns_autofill_portal_settings'); ?></h5>

                        <div class="form-group">
                            <div class="checkbox checkbox-primary">
                                <input type="checkbox" name="mns_autofill_enable_customer_portal" id="mns_autofill_enable_customer_portal" value="1" <?= $settings['enable_customer_portal'] === '1' ? 'checked' : ''; ?>>
                                <label for="mns_autofill_enable_customer_portal">
                                    <?= _l('mns_autofill_enable_customer_portal'); ?>
                                </label>
                            </div>
                            <p class="text-muted mleft25"><?= _l('mns_autofill_enable_customer_portal_help'); ?></p>
                        </div>

                        <hr />

                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">
                                    <?= _l('submit'); ?>
                                </button>
                            </div>
                        </div>

                        <?= form_close(); ?>

                        <hr />

                        <h5 class="font-bold mbot15"><?= _l('mns_autofill_apis_info'); ?></h5>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="well">
                                    <h6 class="font-bold">
                                        <i class="fa fa-building"></i> ReceitaWS (CNPJ)
                                    </h6>
                                    <p class="text-muted no-margin">
                                        <?= _l('mns_autofill_receitaws_info'); ?>
                                    </p>
                                    <a href="https://receitaws.com.br" target="_blank" class="mtop10 display-block">
                                        <i class="fa fa-external-link"></i> receitaws.com.br
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="well">
                                    <h6 class="font-bold">
                                        <i class="fa fa-map-marker"></i> ViaCEP (CEP)
                                    </h6>
                                    <p class="text-muted no-margin">
                                        <?= _l('mns_autofill_viacep_info'); ?>
                                    </p>
                                    <a href="https://viacep.com.br" target="_blank" class="mtop10 display-block">
                                        <i class="fa fa-external-link"></i> viacep.com.br
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
