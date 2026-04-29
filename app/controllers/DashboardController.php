<?php
namespace App\Controllers;
use App\Models\ClientModel;
use App\Models\ConfigModel;
use App\Models\AppointmentModel;
use App\Helpers\Response;
use App\Models\StatsModel;


class DashboardController {
    public function index() {
        global $global_config;
        \App\Middlewares\AuthMiddleware::checkAdmin();
        
        $isAjax = isset($_GET['ajax']);
        $statsModel = new StatsModel();
        $appointmentModel = new AppointmentModel();

        $stats = $statsModel->getSummary();
        $recent_appointments = $statsModel->getRecentActivity(5);
        $top_customers = $statsModel->getTopLoyalty(3);
        
        require_once __DIR__ . '/../../resources/views/admin/dashboard.php';
    }

    /**
     * API: Marca todas las notificaciones como leídas
     */
    public function markNotificationsRead() {
        \App\Middlewares\AuthMiddleware::checkAdmin();
        try {
            $notificationModel = new \App\Models\NotificationModel();
            $notificationModel->markAllAsRead();
            Response::json(['success' => true]);
        } catch (\Exception $e) {
            Response::json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * API: Obtiene las notificaciones actuales (Count + HTML) para Polling
     */
    public function getNotifications() {
        \App\Middlewares\AuthMiddleware::checkAdmin();
        try {
            $notificationModel = new \App\Models\NotificationModel();
            $count = $notificationModel->countUnread();
            $notifications = $notificationModel->getRecent(15);
            
            ob_start();
            if (empty($notifications)) {
                echo '<p class="p-8 text-center text-xs text-slate-400 italic">No tienes notificaciones aún.</p>';
            } else {
                foreach ($notifications as $n) {
                    $conf = \App\Helpers\EventHelper::getStyle($n['tipo']);
                    ?>
                    <div class="p-4 border-b border-slate-50 hover:bg-slate-50 transition-colors flex gap-3 <?php echo !$n['leida'] ? 'bg-slate-50/50' : ''; ?>">
                        <div class="w-10 h-10 rounded-xl <?php echo $conf['bg']; ?> flex items-center justify-center text-sm shadow-sm shrink-0">
                            <i class="fas <?php echo $conf['icon']; ?> <?php echo $conf['color']; ?>"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-700 leading-tight mb-1"><?php echo htmlspecialchars($n['mensaje']); ?></p>
                            <div class="flex items-center gap-2">
                                <?php echo \App\Helpers\EventHelper::renderBadge($n['tipo']); ?>
                                <span class="text-[10px] text-slate-400"><?php echo date('d M, h:i A', strtotime($n['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            $html = ob_get_clean();

            Response::json([
                'success' => true,
                'count' => $count,
                'latest_msg' => !empty($notifications) ? $notifications[0]['mensaje'] : '',
                'html' => $html
            ]);
        } catch (\Exception $e) {
            Response::json(['error' => $e->getMessage()], 500);
        }
    }
}