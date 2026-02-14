<?php $url = parse_url($_SERVER["REQUEST_URI"])["path"]; ?>

          <div class="settings-sidebar">
            <ul class="settings-menu">
                <li>
                    <a href="/TeamProjectManage/public/index.php/settings#profile" class="settings-menu-item <?= ($url == '/TeamProjectManage/public/index.php/settings') ? 'active' : ''; ?>" data-sectionhighlight="profile" <?php if($url != '/TeamProjectManage/public/index.php/settings/reset') : ?>data-section="profile"<?php endif; ?>>
                        <i class="fas fa-user"></i>
                        <span>Profile</span>
                    </a>
                </li>
                <li>
                    <a href="/TeamProjectManage/public/index.php/settings#account" class="settings-menu-item" data-sectionhighlight="account" <?php if($url != '/TeamProjectManage/public/index.php/settings/reset') : ?>data-section="account"<?php endif; ?>>
                        <i class="fas fa-user-circle"></i>
                        <span>Account</span>
                    </a>
                </li>
                <li>
                    <a href="/TeamProjectManage/public/index.php/settings#security" class="settings-menu-item" data-sectionhighlight="security" <?php if($url != '/TeamProjectManage/public/index.php/settings/reset') : ?>data-section="security"<?php endif; ?>>
                        <i class="fas fa-shield-alt"></i>
                        <span>Security</span>
                    </a>
                </li>
                <?php if ($_SESSION['user']['permission'] === 'manager'): ?>
                <li>
                    <a href="/TeamProjectManage/public/index.php/settings/reset" class="settings-menu-item <?= ($url == '/TeamProjectManage/public/index.php/settings/reset') ? 'active' : ''; ?>" data-sectionhighlight="reset">
                        <i class="fas fa-lock"></i>
                        <span>Reset</span>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
          </div>