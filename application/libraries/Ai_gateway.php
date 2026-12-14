<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * AI Gateway Adapter
 * Sinh bản dự thảo nhận xét lâm sàng hoàn toàn động từ dữ liệu của thành viên đang xem.
 */
class Ai_gateway
{
    private $mode = 'mock_adapter';
    private $endpoint = '';
    private $model_version = 'medgemma-2-e4b-mock-v1.0';
    private $prompt_version = 'eterna-copilot-prompt-v1.0';

    public function __construct($config = array())
    {
        if (!empty($config['ai_gateway_mode'])) {
            $this->mode = $config['ai_gateway_mode'];
        }
        if (!empty($config['ai_gateway_endpoint'])) {
            $this->endpoint = $config['ai_gateway_endpoint'];
        }
        if (!empty($config['ai_model_version'])) {
            $this->model_version = $config['ai_model_version'];
        }
    }

    public function get_metadata()
    {
        return array(
            'mode' => $this->mode,
            'endpoint' => $this->endpoint,
            'model_version' => $this->model_version,
            'prompt_version' => $this->prompt_version,
        );
    }

    public function generate_clinical_draft($member, $comparisons, $pathways, $safety_alerts)
    {
        if ($this->mode === 'disabled') {
            return array(
                'status' => 'disabled',
                'doctor_summary' => 'Chức năng gợi ý tự động đang tạm tắt. Bác sĩ vui lòng đánh giá trực tiếp trên hồ sơ.',
                'member_summary' => 'Bác sĩ sẽ trực tiếp trao đổi kết quả và kế hoạch chăm sóc với bạn.',
                'citations' => array(),
                'meta' => $this->get_metadata(),
            );
        }

        if (empty($comparisons) && empty($safety_alerts)) {
            return array(
                'status' => 'draft',
                'doctor_summary' => 'Thành viên ' . $member['ccode'] . ' (' . $member['cname'] . ') chưa có dữ liệu xét nghiệm hoặc hồ sơ lâm sàng. Vui lòng tải lên tài liệu hoặc nhập chỉ số nền tại màn hình Health Timeline.',
                'member_summary' => 'Hồ sơ của bạn đã được khởi tạo. Sau khi có kết quả xét nghiệm đầu vào, bác sĩ sẽ gửi tóm tắt đánh giá và kế hoạch chăm sóc chi tiết.',
                'citations' => array(),
                'meta' => $this->get_metadata(),
            );
        }

        $red_pathways = array();
        $yellow_pathways = array();
        $green_pathways = array();
        foreach ($pathways as $pw) {
            if ($pw['cpriority_color'] === 'red') {
                $red_pathways[] = $pw['cpathway_name'] . ': ' . $pw['cproblem_summary'];
            } elseif ($pw['cpriority_color'] === 'yellow') {
                $yellow_pathways[] = $pw['cpathway_name'] . ': ' . $pw['cproblem_summary'];
            } elseif ($pw['cpriority_color'] === 'green') {
                $green_pathways[] = $pw['cpathway_name'];
            }
        }

        $doctor_lines = array();
        $doctor_lines[] = 'Tổng hợp hồ sơ thành viên ' . $member['ccode'] . ' — ' . $member['cname'] . ':';
        if (!empty($red_pathways)) {
            $doctor_lines[] = '• Nhóm ưu tiên Đỏ: ' . implode(' | ', $red_pathways) . '.';
        }
        if (!empty($yellow_pathways)) {
            $doctor_lines[] = '• Nhóm cần rà soát Vàng: ' . implode(' | ', $yellow_pathways) . '.';
        }
        if (!empty($green_pathways)) {
            $doctor_lines[] = '• Nhóm ổn định (Xanh): ' . implode(', ', $green_pathways) . '.';
        }

        $citations = array();
        $seen_sources = array();
        foreach ($comparisons as $c) {
            if (!empty($c['rule_note']) && ($c['cflag'] === 'critical' || $c['cflag'] === 'high' || $c['ccode'] === 'VIT_D_25OH')) {
                $doctor_lines[] = '• Lưu ý ' . $c['cname'] . ': ' . $c['rule_note'];
            }
            if (!empty($c['csource_id'])) {
                $key = $c['csource_id'] . '_' . $c['nsource_page'];
                if (!isset($seen_sources[$key])) {
                    $seen_sources[$key] = true;
                    $citations[] = array(
                        'source_id' => $c['csource_id'],
                        'page' => $c['nsource_page'],
                        'note' => $c['cname'] . ': ' . $c['latest_value'] . ' ' . $c['cunit'],
                    );
                }
            }
        }

        if (!empty($safety_alerts)) {
            $doctor_lines[] = '• Cảnh báo an toàn: Có ' . count($safety_alerts) . ' mục cần bác sĩ/điều dưỡng xác minh trước khi khóa kế hoạch.';
        }

        $member_summary = 'Chào ' . $member['cname'] . ', hệ thống đã tổng hợp các chỉ số mới nhất của bạn. ';
        if (!empty($red_pathways) || !empty($yellow_pathways)) {
            $member_summary .= 'Một số chỉ số cần được bác sĩ ưu tiên theo dõi và rà soát lại thuốc đang dùng để điều chỉnh kế hoạch chăm sóc phù hợp và an toàn nhất cho bạn.';
        } else {
            $member_summary .= 'Các chỉ số hiện có đang trong ngưỡng ổn định. Bác sĩ sẽ tiếp tục theo dõi định kỳ cùng bạn.';
        }

        return array(
            'status' => 'draft',
            'doctor_summary' => implode("\n", $doctor_lines),
            'member_summary' => $member_summary,
            'citations' => $citations,
            'meta' => $this->get_metadata(),
        );
    }
}
