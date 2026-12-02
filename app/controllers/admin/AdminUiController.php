<?php
declare(strict_types=1);

final class AdminUiController extends AdminController
{    public function dashboardSettings(): void
    {
        $ui = new UiSetting();
        $this->adminView('admin.ui.dashboard_settings', [
            'title'     => 'Dashboard Layout',
            'activeNav' => 'ui_dashboard',
            'settings'  => [
                'show_trend'     => $ui->get('dash_show_trend', '1'),
                'trend_months'   => $ui->get('dash_trend_months', '6'),
                'show_category'  => $ui->get('dash_show_category', '1'),
                'show_recent'    => $ui->get('dash_show_recent', '1'),
                'recent_count'   => $ui->get('dash_recent_count', '8'),
                'card_order'     => $ui->get('dash_card_order', 'income,expense,balance,savings'),
                'hidden_cards'   => $ui->get('dash_hidden_cards', ''),
                'chart_type'     => $ui->get('dash_chart_type', 'doughnut'),
                'show_actions'   => $ui->get('dash_show_actions', '1'),
                'exclude_cats'   => $ui->get('dash_exclude_cats', ''),
            ],
        ]);
    }

    public function saveDashboardSettings(): void
    {
        $this->checkCsrf('/admin/ui/dashboard');
        $ui = new UiSetting();
        $ui->set('dash_show_trend',   isset($_POST['show_trend']) ? '1' : '0');
        $ui->set('dash_trend_months', (string)max(1, min(12, (int)($_POST['trend_months'] ?? 6))));
        $ui->set('dash_show_category',isset($_POST['show_category']) ? '1' : '0');
        $ui->set('dash_show_recent',  isset($_POST['show_recent']) ? '1' : '0');
        $ui->set('dash_recent_count', (string)max(1, min(50, (int)($_POST['recent_count'] ?? 8))));
        
        // New Settings
        $ui->set('dash_card_order', implode(',', $_POST['card_order'] ?? ['income','expense','balance','savings']));
        $ui->set('dash_hidden_cards', implode(',', $_POST['hidden_cards'] ?? []));
        $ui->set('dash_chart_type', in_array($_POST['chart_type'] ?? '', ['doughnut','pie','bar']) ? $_POST['chart_type'] : 'doughnut');
        $ui->set('dash_show_actions', isset($_POST['show_actions']) ? '1' : '0');
        
        $excluded = array_filter(array_map('intval', $_POST['exclude_cats'] ?? []));
        $ui->set('dash_exclude_cats', implode(',', $excluded));

        activity('admin.ui_dashboard_save');
        flash('success', 'Dashboard layout updated.');
        $this->redirect('/admin/ui/dashboard');
    }

    public function feedSettings(): void
    {
        $ui = new UiSetting();
        $db = Database::getInstance();
        
        // Get categories for the exclude dropdown
        $categories = $db->query("SELECT id, name FROM categories WHERE type = 'expense' ORDER BY name")->fetchAll();

        $this->adminView('admin.ui.feed_settings', [
            'title'       => 'Feed Settings',
            'activeNav'   => 'ui_feed',
            'postsPerPage'=> $ui->get('feed_posts_per_page', '20'),
            'feedEnabled' => $ui->get('module_feed_enabled', '1'),
            'dashEnabled' => $ui->get('module_dashboard_enabled', '1'),
            'announcement'=> $ui->get('feed_pinned_announcement', ''),
            'allowedTypes'=> $ui->get('feed_allowed_types', 'income,expense,manual'),
        ]);
    }

    public function saveFeedSettings(): void
    {
        $this->checkCsrf('/admin/ui/feed');
        $ui = new UiSetting();
        $ui->set('feed_posts_per_page', (string)max(5, min(100, (int)($_POST['posts_per_page'] ?? 20))));
        $ui->set('module_feed_enabled', isset($_POST['feed_enabled']) ? '1' : '0');
        $ui->set('module_dashboard_enabled', isset($_POST['dash_enabled']) ? '1' : '0');
        
        // New Settings
        $ui->set('feed_pinned_announcement', trim((string)($_POST['announcement'] ?? '')));
        $ui->set('feed_allowed_types', implode(',', $_POST['allowed_types'] ?? ['manual']));

        activity('admin.ui_feed_save');
        flash('success', 'Feed settings updated.');
        $this->redirect('/admin/ui/feed');
    }
    



    public function formBuilderIncome(): void
    {
        $this->renderBuilder('income');
    }

    public function formBuilderExpense(): void
    {
        $this->renderBuilder('expense');
    }

    private function renderBuilder(string $module): void
    {
        $formFields = new FormField();
        $this->adminView('admin.ui.form_builder', [
            'title'     => ucfirst($module) . ' Form Builder',
            'activeNav' => 'ui_' . $module,
            'module'    => $module,
            'fields'    => $formFields->getForModule($module, false),
        ]);
    }

    public function saveFormOrder(): void
    {
        $input = $this->jsonInput();
        if (!Auth::validateCsrf($input[CSRF_TOKEN_NAME] ?? null)) {
            $this->json(['ok' => false, 'msg' => 'csrf'], 419);
        }
        
        $order = $input['order'] ?? [];
        $db = Database::getInstance();
        $stmt = $db->prepare('UPDATE form_fields SET display_order = ? WHERE id = ?');
        foreach ($order as $idx => $id) {
            $stmt->execute([$idx + 1, (int)$id]);
        }
        $this->json(['ok' => true]);
    }

    public function toggleField(): void
    {
        $this->checkCsrf('/admin');
        $id = (int)($_POST['id'] ?? 0);
        $ff = (new FormField())->find($id);
        if ($ff) {
            Database::getInstance()->prepare('UPDATE form_fields SET is_active = ? WHERE id = ?')
                ->execute([$ff['is_active'] ? 0 : 1, $id]);
            activity('admin.field_toggle', 'form_field', $id);
        }
        $this->redirect('/admin/ui/' . ($ff['module'] ?? 'income'));
    }

    public function addField(): void
    {
        $this->checkCsrf('/admin');
        $module    = in_array($_POST['module'] ?? '', ['income','expense']) ? $_POST['module'] : 'income';
        $label     = trim((string)($_POST['label'] ?? ''));
        $type      = in_array($_POST['type'] ?? '', ['text','number','date','textarea','image','select']) ? $_POST['type'] : 'text';
        $required  = isset($_POST['is_required']) ? 1 : 0;
        $options   = trim((string)($_POST['select_options'] ?? ''));
        $key       = 'custom_' . preg_replace('/[^a-z0-9]/', '', strtolower($label)) . '_' . rand(100, 999);

        if ($label === '') {
            flash('error', 'Field label is required.');
            $this->redirect('/admin/ui/' . $module);
        }

        (new FormField())->insert([
            'module'         => $module,
            'field_key'      => $key,
            'field_label'    => $label,
            'field_type'     => $type,
            'is_required'    => $required,
            'is_core'        => 0,
            'select_options' => $type === 'select' ? $options : null,
            'display_order'  => 99,
            'is_active'      => 1,
        ]);
        activity('admin.field_add', 'form_field', 0);
        flash('success', 'Custom field added.');
        $this->redirect('/admin/ui/' . $module);
    }

    public function deleteField(): void
    {
        $this->checkCsrf('/admin');
        $id = (int)($_POST['id'] ?? 0);
        $ff = (new FormField())->find($id);
        
        if (!$ff) $this->redirect('/admin');
        if ($ff['is_core']) {
            flash('error', 'Core fields cannot be deleted.');
            $this->redirect('/admin/ui/' . $ff['module']);
        }
        (new FormField())->delete($id);
        activity('admin.field_delete', 'form_field', $id);
        flash('success', 'Field deleted.');
        $this->redirect('/admin/ui/' . $ff['module']);
    }

    private function checkCsrf(string $redir): void
    {
        if (!Auth::validateCsrf($_POST[CSRF_TOKEN_NAME] ?? null)) {
            flash('error', 'Security token expired.');
            $this->redirect($redir);
        }
    }
}