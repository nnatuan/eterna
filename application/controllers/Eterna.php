<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * ETERNA Intelligence 1.0 - Web Portal Controller
 * Hỗ trợ đa hồ sơ thành viên thực tế (không hard-code mã hồ sơ), đầy đủ luồng nghiệp vụ lâm sàng.
 */
class Eterna extends CI_Controller
{
    private $current_actor = array();

    public function __construct()
    {
        parent::__construct();
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        if (empty($_SESSION['eterna_user'])) {
            redirect('auth/login');
            exit;
        }
        $this->current_actor = $_SESSION['eterna_user'];

        $this->load->model('Eterna_clinical_model', 'clinical');
        $configs = $this->clinical->get_configs();

        $this->load->library('Clinical_rules_engine');
        $this->load->library('Ai_gateway', $configs);
    }

    private function resolve_active_member_code($requested_code = null)
    {
        if (!empty($requested_code)) {
            $m = $this->clinical->get_member_by_code($requested_code);
            if ($m) {
                $_SESSION['eterna_active_member'] = $m['ccode'];
                return $m['ccode'];
            }
        }
        if (!empty($_SESSION['eterna_active_member'])) {
            $m = $this->clinical->get_member_by_code($_SESSION['eterna_active_member']);
            if ($m) {
                return $m['ccode'];
            }
        }
        $members = $this->clinical->get_members();
        if (!empty($members)) {
            $_SESSION['eterna_active_member'] = $members[0]['ccode'];
            return $members[0]['ccode'];
        }
        return '';
    }

    private function build_common_data($active_nav, $requested_member_code = null)
    {
        $members = $this->clinical->get_members();
        $member_code = $this->resolve_active_member_code($requested_member_code);
        $member = $member_code ? $this->clinical->get_member_by_code($member_code) : null;

        $documents = $member_code ? $this->clinical->get_documents($member_code) : array();
        $observations = $member_code ? $this->clinical->get_observations($member_code) : array();
        $medications = $member_code ? $this->clinical->get_medications($member_code) : array();
        $intervention_events = $member_code ? $this->clinical->get_intervention_events($member_code) : array();
        $protocols = $this->clinical->get_protocols();

        $comparison_result = $this->clinical_rules_engine->compare_observations($observations);
        $pathways = $member ? $this->clinical_rules_engine->evaluate_12_pathways($member, $observations, $documents, $medications, $intervention_events) : array();
        $safety_alerts = $this->clinical_rules_engine->evaluate_safety_alerts($documents, $medications, $intervention_events, $protocols);

        $open_tasks_count = count($this->clinical->get_tasks(array('status' => 'open')));

        return array(
            'active_nav' => $active_nav,
            'actor' => $this->current_actor,
            'members' => $members,
            'member' => $member,
            'member_code' => $member_code,
            'documents' => $documents,
            'observations' => $observations,
            'medications' => $medications,
            'intervention_events' => $intervention_events,
            'protocols' => $protocols,
            'comparisons' => $comparison_result['comparisons'],
            'predictions' => $comparison_result['predictions'],
            'pathways' => $pathways,
            'pathways_catalog' => $this->clinical_rules_engine->get_pathways_catalog(),
            'safety_alerts' => $safety_alerts,
            'open_tasks_count' => $open_tasks_count,
            'ai_meta' => $this->ai_gateway->get_metadata(),
            'flash_msg' => isset($_SESSION['eterna_flash']) ? $_SESSION['eterna_flash'] : null,
        );
    }

    private function set_flash($type, $text)
    {
        $_SESSION['eterna_flash'] = array('type' => $type, 'text' => $text);
    }

    private function clear_flash()
    {
        unset($_SESSION['eterna_flash']);
    }

    /**
     * Chuyển nhanh hồ sơ đang xem trên Topbar hoặc từ Danh sách thành viên
     */
    public function switch_member()
    {
        $code = trim((string)$this->input->post('member_code'));
        $redirect_to = $this->input->post('redirect_to') ? $this->input->post('redirect_to') : 'eterna';
        if ($code !== '') {
            $m = $this->clinical->get_member_by_code($code);
            if ($m) {
                $_SESSION['eterna_active_member'] = $m['ccode'];
                $this->set_flash('info', 'Đã chuyển sang hồ sơ: ' . $m['ccode'] . ' — ' . $m['cname']);
            }
        }
        redirect($redirect_to);
    }

    public function select_member($code = '')
    {
        $m = $this->clinical->get_member_by_code($code);
        if ($m) {
            $_SESSION['eterna_active_member'] = $m['ccode'];
            $this->set_flash('info', 'Đang xem hồ sơ: ' . $m['ccode'] . ' — ' . $m['cname']);
        }
        redirect('eterna');
    }

    /**
     * Danh sách thành viên & Tạo mới hồ sơ
     */
    public function members()
    {
        $search = trim((string)$this->input->get('q'));
        $risk = $this->input->get('risk') ? $this->input->get('risk') : 'all';
        $data = $this->build_common_data('members');
        $data['search_q'] = $search;
        $data['filter_risk'] = $risk;
        $data['member_list'] = $this->clinical->get_members($search, $risk);

        $this->clear_flash();
        $this->load->view('eterna/layout_header', $data);
        $this->load->view('eterna/members', $data);
        $this->load->view('eterna/layout_footer', $data);
    }

    public function create_member()
    {
        $ccode = strtoupper(trim((string)$this->input->post('ccode')));
        $cname = trim((string)$this->input->post('cname'));
        if ($ccode === '' || $cname === '') {
            $this->set_flash('danger', 'Vui lòng nhập đầy đủ Mã thành viên và Họ tên.');
            redirect('eterna/members');
            return;
        }
        if ($this->clinical->get_member_by_code($ccode)) {
            $this->set_flash('danger', 'Mã thành viên ' . $ccode . ' đã tồn tại.');
            redirect('eterna/members');
            return;
        }

        $insert = array(
            'ccode' => $ccode,
            'cname' => $cname,
            'nbirth_year' => (int)$this->input->post('nbirth_year') ?: null,
            'cgender' => trim((string)$this->input->post('cgender')) ?: 'Nam',
            'ctenant' => 'ETERNA_PMH',
            'cgroup' => trim((string)$this->input->post('cgroup')) ?: 'Longevity Member',
            'nprimary_doctor_id' => 1,
            'callergies' => trim((string)$this->input->post('callergies')) ?: 'Chưa ghi nhận dị ứng',
            'cchronic_conditions' => trim((string)$this->input->post('cchronic_conditions')),
            'cgoal_summary' => trim((string)$this->input->post('cgoal_summary')),
            'nrisk_tier' => 'gray',
            'nis_demo' => 0,
            'nstatus' => 1,
        );
        $this->clinical->create_member($insert, $this->current_actor['nid'], $this->current_actor['crole']);
        $_SESSION['eterna_active_member'] = $ccode;
        $this->set_flash('success', 'Đã tạo mới hồ sơ ' . $ccode . ' — ' . $cname);
        redirect('eterna');
    }

    /**
     * Member Dashboard
     */
    public function index($member_code = null)
    {
        $data = $this->build_common_data('dashboard', $member_code);
        $data['care_plan'] = $data['member_code'] ? $this->clinical->get_care_plan($data['member_code']) : null;
        $data['care_plan_items'] = $data['care_plan'] ? $this->clinical->get_care_plan_items($data['care_plan']['nid']) : array();
        $data['ai_draft'] = $data['member'] ? $this->ai_gateway->generate_clinical_draft(
            $data['member'],
            $data['comparisons'],
            $data['pathways'],
            $data['safety_alerts']
        ) : null;

        $this->clear_flash();
        $this->load->view('eterna/layout_header', $data);
        $this->load->view('eterna/dashboard', $data);
        $this->load->view('eterna/layout_footer', $data);
    }

    /**
     * Health Timeline + Nhập xét nghiệm / tài liệu / thuốc
     */
    public function timeline($member_code = null)
    {
        $doc_type = $this->input->get('type') ? $this->input->get('type') : 'all';
        $data = $this->build_common_data('timeline', $member_code);
        $data['filter_type'] = $doc_type;
        $data['filtered_documents'] = $data['member_code'] ? $this->clinical->get_documents($data['member_code'], $doc_type) : array();

        $this->clear_flash();
        $this->load->view('eterna/layout_header', $data);
        $this->load->view('eterna/timeline', $data);
        $this->load->view('eterna/layout_footer', $data);
    }

    public function add_observation()
    {
        $member_code = $this->resolve_active_member_code();
        $code = strtoupper(trim((string)$this->input->post('ccode')));
        $cname = trim((string)$this->input->post('cname'));
        $fvalue = (float)$this->input->post('fvalue');
        $cunit = trim((string)$this->input->post('cunit'));
        $ref_low = $this->input->post('cref_low') !== '' ? (float)$this->input->post('cref_low') : null;
        $ref_high = $this->input->post('cref_high') !== '' ? (float)$this->input->post('cref_high') : null;
        $dobserved = $this->input->post('dobserved_at') ?: date('Y-m-d');

        $flag = 'normal';
        if ($ref_high !== null && $fvalue > $ref_high) {
            $flag = 'high';
        } elseif ($ref_low !== null && $fvalue < $ref_low) {
            $flag = 'low';
        }

        $source_id = 'LAB-' . date('ymd-His');
        $doc_data = array(
            'csource_id' => $source_id,
            'cmember_code' => $member_code,
            'cdoc_type' => trim((string)$this->input->post('cdoc_type')) ?: 'lab',
            'ctitle' => trim((string)$this->input->post('doc_title')) ?: ('Kết quả ' . $cname . ' (' . $dobserved . ')'),
            'cfile_name' => trim((string)$this->input->post('cfile_name')) ?: ($source_id . '.pdf'),
            'cparse_status' => 'parsed',
            'creview_note' => 'Nhập trực tiếp trên hệ thống',
            'dobserved_at' => $dobserved,
        );

        $obs_data = array(
            'cmember_code' => $member_code,
            'csource_id' => $source_id,
            'nsource_page' => 1,
            'ccode' => $code,
            'cname' => $cname,
            'cpathway_code' => trim((string)$this->input->post('cpathway_code')) ?: 'metabolic_cv',
            'fvalue' => $fvalue,
            'cunit' => $cunit,
            'fvalue_norm' => $fvalue,
            'cunit_norm' => $cunit,
            'cref_low' => $ref_low,
            'cref_high' => $ref_high,
            'cmethod' => trim((string)$this->input->post('cmethod')) ?: 'Direct Lab',
            'cmeasurement_type' => trim((string)$this->input->post('cmeasurement_type')) ?: 'direct',
            'cverification_status' => 'verified',
            'cflag' => $flag,
            'ctimepoint_label' => $dobserved,
            'dobserved_at' => $dobserved,
        );

        $this->clinical->add_document_and_observation($doc_data, $obs_data, $this->current_actor['nid'], $this->current_actor['crole']);
        $this->set_flash('success', 'Đã lưu chỉ số ' . $cname . ' (' . $fvalue . ' ' . $cunit . ') cho hồ sơ ' . $member_code);
        redirect('eterna/timeline');
    }

    public function add_medication()
    {
        $member_code = $this->resolve_active_member_code();
        $data = array(
            'cmember_code' => $member_code,
            'cmedication_name' => trim((string)$this->input->post('cmedication_name')),
            'cdose' => trim((string)$this->input->post('cdose')),
            'croute' => trim((string)$this->input->post('croute')) ?: 'Uống',
            'cfrequency' => trim((string)$this->input->post('cfrequency')),
            'cinstruction_note' => trim((string)$this->input->post('cinstruction_note')),
            'cstatus' => trim((string)$this->input->post('cstatus')) ?: 'active',
            'cwarning_flag' => trim((string)$this->input->post('cwarning_flag')) ?: null,
            'dprescribed_at' => $this->input->post('dprescribed_at') ?: date('Y-m-d'),
        );
        $this->clinical->add_medication($data, $this->current_actor['nid'], $this->current_actor['crole']);
        $this->set_flash('success', 'Đã ghi nhận thuốc ' . $data['cmedication_name'] . ' cho hồ sơ ' . $member_code);
        redirect('eterna/timeline');
    }

    /**
     * Clinical Assessment (12 Pathways)
     */
    public function assessment($member_code = null)
    {
        $data = $this->build_common_data('assessment', $member_code);
        $this->clear_flash();
        $this->load->view('eterna/layout_header', $data);
        $this->load->view('eterna/assessment', $data);
        $this->load->view('eterna/layout_footer', $data);
    }

    /**
     * Diagnostic Planner
     */
    public function diagnostics($member_code = null)
    {
        $data = $this->build_common_data('diagnostics', $member_code);
        $data['diagnostic_plans'] = $data['member_code'] ? $this->clinical->get_diagnostic_plans($data['member_code']) : array();
        $this->clear_flash();
        $this->load->view('eterna/layout_header', $data);
        $this->load->view('eterna/diagnostics', $data);
        $this->load->view('eterna/layout_footer', $data);
    }

    public function add_diagnostic_plan()
    {
        $member_code = $this->resolve_active_member_code();
        $data = array(
            'cmember_code' => $member_code,
            'cpathway_code' => trim((string)$this->input->post('cpathway_code')) ?: 'metabolic_cv',
            'ctest_code' => strtoupper(trim((string)$this->input->post('ctest_code'))),
            'ctest_name' => trim((string)$this->input->post('ctest_name')),
            'creason' => trim((string)$this->input->post('creason')),
            'cpriority' => trim((string)$this->input->post('cpriority')) ?: 'medium',
            'cprev_result' => trim((string)$this->input->post('cprev_result')) ?: 'Chưa có',
            'cplanned_timing' => trim((string)$this->input->post('cplanned_timing')) ?: 'Trong 7 ngày',
            'csource_rule' => 'Bác sĩ / Điều phối đề xuất',
            'capproval_status' => 'pending',
        );
        $this->clinical->add_diagnostic_plan($data, $this->current_actor['nid'], $this->current_actor['crole']);
        $this->set_flash('success', 'Đã thêm đề xuất kiểm tra: ' . $data['ctest_name']);
        redirect('eterna/diagnostics');
    }

    /**
     * Intervention Planner
     */
    public function interventions($member_code = null)
    {
        $data = $this->build_common_data('interventions', $member_code);
        $data['care_plan'] = $data['member_code'] ? $this->clinical->get_care_plan($data['member_code']) : null;
        $data['care_plan_items'] = $data['care_plan'] ? $this->clinical->get_care_plan_items($data['care_plan']['nid']) : array();
        $data['audit_events'] = $this->clinical->get_audit_events(10);

        $this->clear_flash();
        $this->load->view('eterna/layout_header', $data);
        $this->load->view('eterna/interventions', $data);
        $this->load->view('eterna/layout_footer', $data);
    }

    public function create_care_plan()
    {
        $member_code = $this->resolve_active_member_code();
        $data = array(
            'cmember_code' => $member_code,
            'nversion' => 1,
            'ctitle' => trim((string)$this->input->post('ctitle')) ?: ('Kế hoạch can thiệp ' . (int)$this->input->post('nhorizon_days') . ' ngày'),
            'nhorizon_days' => (int)$this->input->post('nhorizon_days') ?: 90,
            'cstatus' => 'draft',
            'nis_locked' => 0,
            'csummary_doctor' => trim((string)$this->input->post('csummary_doctor')),
            'csummary_member' => trim((string)$this->input->post('csummary_member')),
        );
        $this->clinical->create_care_plan($data, $this->current_actor['nid'], $this->current_actor['crole']);
        $this->set_flash('success', 'Đã khởi tạo kế hoạch can thiệp mới cho hồ sơ ' . $member_code);
        redirect('eterna/interventions');
    }

    public function add_care_plan_item()
    {
        $member_code = $this->resolve_active_member_code();
        $care_plan_id = (int)$this->input->post('care_plan_id');
        $protocol_id = (int)$this->input->post('nprotocol_id');
        $prot = $this->clinical->get_protocol_by_id($protocol_id);

        if (!$prot) {
            $this->set_flash('danger', 'Không tìm thấy phác đồ đã chọn.');
            redirect('eterna/interventions');
            return;
        }
        if ((int)$prot['nis_schedulable'] === 0) {
            $this->set_flash('danger', 'Bị chặn bởi Cổng an toàn: Phác đồ "' . $prot['ctitle'] . '" đang ở chế độ chỉ tham khảo nghiên cứu, không được phép lập y lệnh hoặc lên lịch điều trị.');
            redirect('eterna/interventions');
            return;
        }

        $data = array(
            'ncare_plan_id' => $care_plan_id,
            'cmember_code' => $member_code,
            'cproblem_ref' => trim((string)$this->input->post('cproblem_ref')),
            'cgoal' => trim((string)$this->input->post('cgoal')),
            'nprotocol_id' => $protocol_id,
            'cprotocol_version' => $prot['cversion'],
            'cparameters_json' => trim((string)$this->input->post('cparameters_json')) ?: $prot['cparameters_json'],
            'cschedule_rule' => trim((string)$this->input->post('cschedule_rule')) ?: 'Theo lịch phác đồ',
            'csafety_flags_json' => $prot['cprerequisites'],
            'cstop_rules' => $prot['cstop_rules'],
            'cassignee_role' => trim((string)$this->input->post('cassignee_role')) ?: 'coordinator',
            'dreassess_at' => $this->input->post('dreassess_at') ?: date('Y-m-d', strtotime('+90 days')),
            'cstatus' => 'draft',
        );
        $this->clinical->add_care_plan_item($data, $this->current_actor['nid'], $this->current_actor['crole']);
        $this->set_flash('success', 'Đã thêm hạng mục "' . $prot['ctitle'] . '" vào kế hoạch.');
        redirect('eterna/interventions');
    }

    /**
     * Clinical Worklist
     */
    public function worklist()
    {
        $filters = array(
            'role' => $this->input->get('role') ? $this->input->get('role') : 'all',
            'status' => $this->input->get('status') ? $this->input->get('status') : 'all',
            'priority' => $this->input->get('priority') ? $this->input->get('priority') : 'all',
            'member_code' => $this->input->get('member') ? $this->input->get('member') : 'all',
        );
        $data = $this->build_common_data('worklist');
        $data['filters'] = $filters;
        $data['tasks'] = $this->clinical->get_tasks($filters);

        $this->clear_flash();
        $this->load->view('eterna/layout_header', $data);
        $this->load->view('eterna/worklist', $data);
        $this->load->view('eterna/layout_footer', $data);
    }

    public function create_task()
    {
        $member_code = trim((string)$this->input->post('cmember_code')) ?: $this->resolve_active_member_code();
        $title = trim((string)$this->input->post('ctitle'));
        $data = array(
            'cmember_code' => $member_code,
            'ctitle' => $title,
            'creason' => trim((string)$this->input->post('creason')),
            'cpriority' => trim((string)$this->input->post('cpriority')) ?: 'medium',
            'crole_target' => trim((string)$this->input->post('crole_target')) ?: 'coordinator',
            'ddue_at' => $this->input->post('ddue_at') ?: date('Y-m-d 17:00:00', strtotime('+1 day')),
            'cstatus' => 'open',
            'clinked_event' => trim((string)$this->input->post('clinked_event')) ?: 'Manual',
            'cunique_key' => $member_code . '_' . strtoupper(substr(md5($title . time()), 0, 8)),
        );
        $this->clinical->create_task($data, $this->current_actor['nid'], $this->current_actor['crole']);
        $this->set_flash('success', 'Đã tạo công việc mới cho ' . $member_code);
        redirect('eterna/worklist');
    }

    /**
     * Protocol Library
     */
    public function protocols()
    {
        $data = $this->build_common_data('protocols');
        $this->clear_flash();
        $this->load->view('eterna/layout_header', $data);
        $this->load->view('eterna/protocols', $data);
        $this->load->view('eterna/layout_footer', $data);
    }

    public function create_protocol()
    {
        if ($this->current_actor['crole'] !== 'doctor' && $this->current_actor['crole'] !== 'admin') {
            $this->set_flash('danger', 'Chỉ Bác sĩ hoặc Quản trị viên mới được thêm phác đồ mới.');
            redirect('eterna/protocols');
            return;
        }
        $approval = trim((string)$this->input->post('cinternal_approval')) ?: 'draft';
        $data = array(
            'cprotocol_code' => strtoupper(trim((string)$this->input->post('cprotocol_code'))),
            'cversion' => trim((string)$this->input->post('cversion')) ?: 'v1.0',
            'deffective_date' => date('Y-m-d'),
            'cowner' => $this->current_actor['cname'],
            'ctitle' => trim((string)$this->input->post('ctitle')),
            'cpathway_code' => trim((string)$this->input->post('cpathway_code')) ?: 'metabolic_cv',
            'ccategory' => trim((string)$this->input->post('ccategory')),
            'ctier' => trim((string)$this->input->post('ctier')) ?: 'core',
            'cevidence_level' => trim((string)$this->input->post('cevidence_level')),
            'cregulatory_status' => trim((string)$this->input->post('cregulatory_status')),
            'cinternal_approval' => $approval,
            'nis_schedulable' => ($approval === 'approved') ? 1 : 0,
            'cparameters_json' => trim((string)$this->input->post('cparameters_json')),
            'ccontraindications' => trim((string)$this->input->post('ccontraindications')),
            'csource_ref' => trim((string)$this->input->post('csource_ref')),
            'csource_context' => trim((string)$this->input->post('csource_context')),
        );
        $this->clinical->create_protocol($data, $this->current_actor['nid'], $this->current_actor['crole']);
        $this->set_flash('success', 'Đã thêm phác đồ ' . $data['cprotocol_code'] . ' vào thư viện.');
        redirect('eterna/protocols');
    }

    /**
     * Evidence Inbox
     */
    public function evidence()
    {
        $data = $this->build_common_data('evidence');
        $data['evidence_records'] = $this->clinical->get_evidence_records();
        $this->clear_flash();
        $this->load->view('eterna/layout_header', $data);
        $this->load->view('eterna/evidence', $data);
        $this->load->view('eterna/layout_footer', $data);
    }

    public function diagnostic_action()
    {
        if ($this->current_actor['crole'] !== 'doctor') {
            $this->set_flash('danger', 'Từ chối quyền: Chỉ Bác sĩ chuyên môn mới được phê duyệt hoặc từ chối chỉ định kiểm tra.');
            redirect('eterna/diagnostics');
            return;
        }
        $plan_id = (int)$this->input->post('plan_id');
        $status = $this->input->post('status');
        $reason = trim((string)$this->input->post('reason'));

        if (in_array($status, array('approved', 'rejected', 'pending'), true)) {
            $this->clinical->update_diagnostic_plan($plan_id, $status, $reason, $this->current_actor['nid'], $this->current_actor['crole']);
            $this->set_flash('success', 'Đã cập nhật trạng thái đề xuất kiểm tra #' . $plan_id);
        }
        redirect('eterna/diagnostics');
    }

    public function approve_care_plan()
    {
        if ($this->current_actor['crole'] !== 'doctor') {
            $this->set_flash('danger', 'Từ chối quyền: Chỉ Bác sĩ được phân quyền mới được phê duyệt và khóa kế hoạch.');
            redirect('eterna/interventions');
            return;
        }
        $care_plan_id = (int)$this->input->post('care_plan_id');
        $ai_meta = $this->ai_gateway->get_metadata();
        $this->clinical->approve_and_lock_care_plan($care_plan_id, $this->current_actor['nid'], $this->current_actor['crole'], $ai_meta);
        $this->set_flash('success', 'Bác sĩ đã phê duyệt & khóa kế hoạch. Các hạng mục hợp lệ đã sẵn sàng chuyển điều phối lịch.');
        redirect('eterna/interventions');
    }

    public function task_action()
    {
        $task_id = (int)$this->input->post('task_id');
        $status = $this->input->post('status');
        $note = trim((string)$this->input->post('resolution_note'));
        if (in_array($status, array('acknowledged', 'in_progress', 'resolved', 'escalated'), true)) {
            $this->clinical->update_task_status($task_id, $status, $note, $this->current_actor['nid'], $this->current_actor['crole']);
            $this->set_flash('success', 'Đã cập nhật công việc #' . $task_id);
        }
        redirect('eterna/worklist');
    }

    public function verify_document()
    {
        $doc_id = (int)$this->input->post('doc_id');
        $note = trim((string)$this->input->post('review_note'));
        if (!empty($note)) {
            $this->clinical->verify_document_conclusion($doc_id, $note, $this->current_actor['nid'], $this->current_actor['crole']);
            $this->set_flash('success', 'Đã lưu kết luận xác minh từ hồ sơ gốc.');
        }
        redirect('eterna/timeline');
    }

    public function evidence_action()
    {
        if ($this->current_actor['crole'] !== 'doctor') {
            $this->set_flash('danger', 'Từ chối quyền: Chỉ Bác sĩ chuyên môn mới được duyệt hoặc từ chối cập nhật bằng chứng.');
            redirect('eterna/evidence');
            return;
        }
        $evidence_id = (int)$this->input->post('evidence_id');
        $status = $this->input->post('status');
        if (in_array($status, array('approved', 'rejected', 'needs_info'), true)) {
            $this->clinical->update_evidence_status($evidence_id, $status, $this->current_actor['nid'], $this->current_actor['crole']);
            $this->set_flash('success', 'Đã cập nhật thẩm định bằng chứng #' . $evidence_id);
        }
        redirect('eterna/evidence');
    }
}
