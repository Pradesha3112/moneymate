<?php
declare(strict_types=1);

final class AdminSettingsController extends AdminController
{
    private Setting $settings;

    public function __construct()
    {
        parent::__construct();
        $this->settings = new Setting();
    }

    // ---------- Default Feed Text ----------
    public function feedSettings(): void
    {
        $this->adminView('admin.feed_settings', [
            'title'         => 'Default Feed Text',
            'activeNav'     => 'feed_settings',
            'incomeTpl'     => $this->settings->get('default_feed_income_text',  'I earned {amount} today 🎉'),
            'expenseTpl'    => $this->settings->get('default_feed_expense_text', 'I spent {amount} on {category}'),
            'sampleIncome'  => Setting::renderTemplate($this->settings->get('default_feed_income_text', ''), ['amount' => '₹5,000', 'category' => 'Salary']),
            'sampleExpense' => Setting::renderTemplate($this->settings->get('default_feed_expense_text', ''), ['amount' => '₹500', 'category' => 'Food']),
        ]);
    }

    public function saveFeedSettings(): void
    {
        $this->checkCsrf('/admin/feed-settings');
        $incomeTpl  = trim((string)($_POST['default_feed_income_text'] ?? ''));
        $expenseTpl = trim((string)($_POST['default_feed_expense_text'] ?? ''));

        if ($incomeTpl === '' || $expenseTpl === '') {
            flash('error', 'Templates cannot be empty.');
            $this->redirect('/admin/feed-settings');
        }
        if (mb_strlen($incomeTpl) > 500 || mb_strlen($expenseTpl) > 500) {
            flash('error', 'Templates max 500 chars.');
            $this->redirect('/admin/feed-settings');
        }

        $this->settings->set('default_feed_income_text', $incomeTpl, Auth::id());
        $this->settings->set('default_feed_expense_text', $expenseTpl, Auth::id());
        activity('admin.feed_settings_update');
        flash('success', 'Feed templates updated.');
        $this->redirect('/admin/feed-settings');
    }

    // ---------- Common Settings ----------
    public function commonSettings(): void
    {
        $this->adminView('admin.common_settings', [
            'title'         => 'Common Settings',
            'activeNav'     => 'common_settings',
            'siteName'      => $this->settings->get('site_name', 'MoneyMate'),
            'siteTagline'   => $this->settings->get('site_tagline', 'Track. Save. Share.'),
            'feedMaxLen'    => $this->settings->get('feed_max_length', '500'),
            'otpExpiry'     => $this->settings->get('otp_expiry_minutes', '10'),
            'loginMax'      => $this->settings->get('login_max_attempts', '5'),
            'loginLock'     => $this->settings->get('login_lockout_minutes', '15'),
        ]);
    }

    public function saveCommonSettings(): void
    {
        $this->checkCsrf('/admin/common-settings');

        $siteName  = trim((string)($_POST['site_name'] ?? ''));
        $tagline   = trim((string)($_POST['site_tagline'] ?? ''));
        $feedMax   = (int)($_POST['feed_max_length'] ?? 500);
        $otpExpiry = (int)($_POST['otp_expiry_minutes'] ?? 10);
        $loginMax  = (int)($_POST['login_max_attempts'] ?? 5);
        $loginLock = (int)($_POST['login_lockout_minutes'] ?? 15);

        if (mb_strlen($siteName) < 2 || mb_strlen($siteName) > 40) {
            flash('error', 'Site name must be 2–40 chars.');
            $this->redirect('/admin/common-settings');
        }
        if ($feedMax < 50 || $feedMax > 2000) {
            flash('error', 'Feed max length must be 50–2000.');
            $this->redirect('/admin/common-settings');
        }
        if ($otpExpiry < 2 || $otpExpiry > 60) {
            flash('error', 'OTP expiry must be 2–60 minutes.');
            $this->redirect('/admin/common-settings');
        }
        if ($loginMax < 3 || $loginMax > 20) {
            flash('error', 'Login max attempts must be 3–20.');
            $this->redirect('/admin/common-settings');
        }
        if ($loginLock < 1 || $loginLock > 120) {
            flash('error', 'Lockout minutes must be 1–120.');
            $this->redirect('/admin/common-settings');
        }

        $this->settings->set('site_name', $siteName, Auth::id());
        $this->settings->set('site_tagline', $tagline, Auth::id());
        $this->settings->set('feed_max_length', (string)$feedMax, Auth::id());
        $this->settings->set('otp_expiry_minutes', (string)$otpExpiry, Auth::id());
        $this->settings->set('login_max_attempts', (string)$loginMax, Auth::id());
        $this->settings->set('login_lockout_minutes', (string)$loginLock, Auth::id());
        activity('admin.common_settings_update');
        flash('success', 'Common settings saved.');
        $this->redirect('/admin/common-settings');
    }

    private function checkCsrf(string $redir): void
    {
        if (!Auth::validateCsrf($_POST[CSRF_TOKEN_NAME] ?? null)) {
            flash('error', 'Security token expired.');
            $this->redirect($redir);
        }
    }
}