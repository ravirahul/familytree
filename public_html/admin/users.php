<?php // admin/users.php
require_once __DIR__ . '/../includes/i18n.php';
?>
<div class="page-title-bar">
    <h2><?= ft_e('Users') ?></h2>
</div>
<div id="tabUsersContent">
    <section class="table-wrap">
        <div class="table-toolbar">
            <div class="table-toolbar-left">
                <div>
                    <strong><?= ft_e('Users') ?></strong>
                    <span id="userCountBadge" class="badge">0</span>
                </div>
                <span><?= ft_e('Manage access & roles') ?></span>
            </div>
            <div class="table-toolbar-right">
                <input id="userSearch" type="text" class="input-chip" placeholder="<?= ft_e('Search email, name') ?>">
                <button class="btn btn-primary" type="button" onclick="startNewUser()"><?= ft_e('New User') ?></button>
            </div>
        </div>
        <div class="table-scroll">
            <table id="usersTable">
                <thead>
                    <tr>
                        <th data-ucol="id">ID</th>
                        <th data-ucol="display_name"><?= ft_e('Name') ?></th>
                        <th data-ucol="email"><?= ft_e('Email') ?></th>
                        <th data-ucol="role"><?= ft_e('Role') ?></th>
                        <th data-ucol="member"><?= ft_e('Linked Member') ?></th>
                        <th data-ucol="last_login_at"><?= ft_e('Last Login') ?></th>
                    </tr>
                </thead>
                <tbody data-sk="table" data-n="5"></tbody>
            </table>
        </div>
    </section>

    <section class="form-wrap" style="margin-top:12px;">
        <div class="form-header">
            <div class="form-header-text">
                <h3 id="userFormTitle"><?= ft_e('Add User') ?></h3>
                <small id="userFormSubtitle"></small>
            </div>
        </div>
        <p class="form-note"><?= ft_e('Create login accounts for family or external users. Password is never shown once saved.') ?></p>

        <form id="userForm" onsubmit="saveUser(event)">
            <input type="hidden" id="userId">

            <div class="form-section">
                <div class="section-title"><?= ft_e('Basic') ?></div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="userDisplayName"><?= ft_e('Display Name') ?></label>
                        <input id="userDisplayName" required>
                    </div>
                    <div class="form-group">
                        <label for="userEmail"><?= ft_e('Email') ?></label>
                        <input id="userEmail" type="email" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="userRole"><?= ft_e('Role') ?></label>
                        <select id="userRole">
                            <option value="viewer"><?= ft_e('Viewer') ?></option>
                            <option value="editor"><?= ft_e('Editor') ?></option>
                            <option value="owner"><?= ft_e('Owner') ?></option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="userMemberId"><?= ft_e('Linked Member') ?></label>
                        <select id="userMemberId">
                            <option value=""><?= ft_e('None') ?></option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="section-title"><?= ft_e('Permissions') ?></div>
                <div class="form-row">
                    <div class="form-group">
                        <label><?= ft_e('Capabilities') ?></label>
                        <div class="checkbox-group">
                            <input type="checkbox" id="permEditMembers">
                            <label for="permEditMembers" style="margin:0;"><?= ft_e('Can edit members') ?></label>
                        </div>
                        <div class="checkbox-group">
                            <input type="checkbox" id="permViewStats">
                            <label for="permViewStats" style="margin:0;"><?= ft_e('Can view stats') ?></label>
                        </div>
                        <div class="checkbox-group">
                            <input type="checkbox" id="permManageMedia">
                            <label for="permManageMedia" style="margin:0;"><?= ft_e('Can manage media') ?></label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="section-title"><?= ft_e('Password') ?></div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="userPassword"><?= ft_e('Password') ?></label>
                        <input id="userPassword" type="password" autocomplete="new-password">
                        <small style="font-size:10px;color:var(--text-muted);" id="userPasswordHelp">
                            <?= ft_e('For new users this is required. For existing users, fill only to change password.') ?>
                        </small>
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:8px;margin-top:16px;">
                <button class="btn btn-primary" type="submit"><?= ft_e('Save User') ?></button>
                <button class="btn btn-ghost" type="button" onclick="startNewUser()"><?= ft_e('Clear') ?></button>
                <button class="btn btn-danger" type="button" onclick="deleteUser()" id="deleteUserBtn" style="margin-left:auto;display:none;"><?= ft_e('Delete') ?></button>
            </div>
        </form>
    </section>
</div>
