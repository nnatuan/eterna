<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Eterna_clinical_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_configs()
    {
        $rows = $this->db->where('nstatus', 1)->get('tconfig')->result_array();
        $out = array();
        foreach ($rows as $r) {
            $out[$r['ccode']] = $r['cvalue'];
        }
        return $out;
    }

    public function get_users()
    {
        return $this->db->where('cstatus', 1)->order_by('nid', 'ASC')->get('tuser')->result_array();
    }

    public function get_user_by_userid($userid)
    {
        return $this->db
            ->where('cuserid', $userid)
            ->where('cstatus', 1)
            ->get('tuser')
            ->row_array();
    }

    public function update_user_last_login($user_id)
    {
        $this->db->where('nid', (int)$user_id)->update('tuser', array(
            'dlast_login' => date('Y-m-d H:i:s'),
        ));
    }

    public function update_user_password($user_id, $password_hash)
    {
        $this->db->where('nid', (int)$user_id)->update('tuser', array(
            'cpassword' => $password_hash,
        ));
    }

    public function get_members($search = '', $risk = 'all')
    {
        $this->db->where('nstatus', 1);
        if (!empty($search)) {
            $this->db->group_start()
                ->like('ccode', $search)
                ->or_like('cname', $search)
                ->or_like('cchronic_conditions', $search)
                ->group_end();
        }
        if (!empty($risk) && $risk !== 'all') {
            $this->db->where('nrisk_tier', $risk);
        }
        return $this->db->order_by('nid', 'DESC')->get('tmember')->result_array();
    }

    public function create_member($data, $actor_id, $actor_role)
    {
        $this->db->insert('tmember', $data);
        $new_id = $this->db->insert_id();
        $this->log_audit($actor_id, $actor_role, 'create_member', 'Member', $data['ccode'], null, json_encode($data), 'Khởi tạo hồ sơ thành viên mới');
        return $new_id;
    }

    public function add_document_and_observation($doc_data, $obs_data, $actor_id, $actor_role)
    {
        $this->db->insert('source_documents', $doc_data);
        $doc_id = $this->db->insert_id();
        if (!empty($obs_data)) {
            $obs_data['nsource_doc_id'] = $doc_id;
            $this->db->insert('observations', $obs_data);
        }
        $this->log_audit($actor_id, $actor_role, 'add_observation', 'Observation', $doc_data['csource_id'], null, json_encode($obs_data), 'Nhập kết quả xét nghiệm / tài liệu mới');
        return $doc_id;
    }

    public function add_medication($data, $actor_id, $actor_role)
    {
        $this->db->insert('medications', $data);
        $id = $this->db->insert_id();
        $this->log_audit($actor_id, $actor_role, 'add_medication', 'Medication', (string)$id, null, json_encode($data), 'Ghi nhận thuốc của thành viên');
        return $id;
    }

    public function add_diagnostic_plan($data, $actor_id, $actor_role)
    {
        $this->db->insert('diagnostic_plans', $data);
        $id = $this->db->insert_id();
        $this->log_audit($actor_id, $actor_role, 'add_diagnostic_plan', 'DiagnosticPlan', (string)$id, null, json_encode($data), 'Thêm đề xuất kiểm tra bổ sung');
        return $id;
    }

    public function create_care_plan($data, $actor_id, $actor_role)
    {
        $this->db->insert('care_plans', $data);
        $id = $this->db->insert_id();
        $this->log_audit($actor_id, $actor_role, 'create_care_plan', 'CarePlan', (string)$id, null, json_encode($data), 'Khởi tạo kế hoạch can thiệp mới');
        return $id;
    }

    public function add_care_plan_item($data, $actor_id, $actor_role)
    {
        $this->db->insert('care_plan_items', $data);
        $id = $this->db->insert_id();
        $this->log_audit($actor_id, $actor_role, 'add_care_plan_item', 'CarePlanItem', (string)$id, null, json_encode($data), 'Bổ sung hạng mục vào kế hoạch');
        return $id;
    }

    public function create_task($data, $actor_id, $actor_role)
    {
        $this->db->insert('clinical_tasks', $data);
        $id = $this->db->insert_id();
        $this->log_audit($actor_id, $actor_role, 'create_task', 'Task', (string)$id, null, json_encode($data), 'Tạo công việc mới trên Worklist');
        return $id;
    }

    public function create_protocol($data, $actor_id, $actor_role)
    {
        $this->db->insert('intervention_protocols', $data);
        $id = $this->db->insert_id();
        $this->log_audit($actor_id, $actor_role, 'create_protocol', 'InterventionProtocol', $data['cprotocol_code'], null, json_encode($data), 'Thêm phác đồ vào Protocol Library');
        return $id;
    }

    public function get_member_by_code($member_code)
    {
        return $this->db->where('ccode', $member_code)->get('tmember')->row_array();
    }

    public function get_documents($member_code, $doc_type = '')
    {
        $this->db->where('cmember_code', $member_code);
        if (!empty($doc_type) && $doc_type !== 'all') {
            $this->db->where('cdoc_type', $doc_type);
        }
        return $this->db->order_by('dobserved_at', 'DESC')->get('source_documents')->result_array();
    }

    public function verify_document_conclusion($doc_id, $note, $actor_id, $actor_role)
    {
        $doc = $this->db->where('nid', (int)$doc_id)->get('source_documents')->row_array();
        if (!$doc) {
            return false;
        }
        $this->db->where('nid', (int)$doc_id)->update('source_documents', array(
            'cparse_status' => 'parsed',
            'creview_note' => $note,
        ));
        $this->log_audit(
            $actor_id,
            $actor_role,
            'verify_document',
            'SourceDocument',
            $doc['csource_id'],
            json_encode(array('cparse_status' => $doc['cparse_status'], 'creview_note' => $doc['creview_note'])),
            json_encode(array('cparse_status' => 'parsed', 'creview_note' => $note)),
            'Nhân viên/Bác sĩ nhập kết luận xác minh từ hồ sơ gốc'
        );
        return true;
    }

    public function get_observations($member_code)
    {
        return $this->db
            ->where('cmember_code', $member_code)
            ->order_by('dobserved_at', 'ASC')
            ->order_by('nid', 'ASC')
            ->get('observations')
            ->result_array();
    }

    public function get_medications($member_code)
    {
        return $this->db
            ->where('cmember_code', $member_code)
            ->order_by('dprescribed_at', 'DESC')
            ->get('medications')
            ->result_array();
    }

    public function get_diagnostic_plans($member_code)
    {
        return $this->db
            ->where('cmember_code', $member_code)
            ->order_by("FIELD(cpriority, 'high', 'medium', 'low')", '', false)
            ->order_by('nid', 'ASC')
            ->get('diagnostic_plans')
            ->result_array();
    }

    public function update_diagnostic_plan($plan_id, $status, $reason, $actor_id, $actor_role)
    {
        $row = $this->db->where('nid', (int)$plan_id)->get('diagnostic_plans')->row_array();
        if (!$row) {
            return false;
        }
        $update = array(
            'capproval_status' => $status,
            'creason' => $reason,
        );
        if ($status === 'approved' || $status === 'rejected') {
            $update['napproved_by'] = (int)$actor_id;
            $update['dapproved_at'] = date('Y-m-d H:i:s');
        }
        $this->db->where('nid', (int)$plan_id)->update('diagnostic_plans', $update);

        $this->log_audit(
            $actor_id,
            $actor_role,
            'diagnostic_' . $status,
            'DiagnosticPlan',
            (string)$plan_id,
            json_encode(array('status' => $row['capproval_status'], 'reason' => $row['creason'])),
            json_encode($update),
            'Cập nhật đề xuất kiểm tra bổ sung'
        );
        return true;
    }

    public function get_protocol_by_id($id)
    {
        return $this->db->where('nid', (int)$id)->get('intervention_protocols')->row_array();
    }

    public function get_protocols($pathway_code = '')
    {
        if (!empty($pathway_code) && $pathway_code !== 'all') {
            $this->db->where('cpathway_code', $pathway_code);
        }
        return $this->db
            ->order_by("FIELD(ctier, 'core', 'enhanced', 'advanced', 'research')", '', false)
            ->order_by('nid', 'ASC')
            ->get('intervention_protocols')
            ->result_array();
    }

    public function get_care_plan($member_code)
    {
        return $this->db
            ->where('cmember_code', $member_code)
            ->order_by('nversion', 'DESC')
            ->get('care_plans')
            ->row_array();
    }

    public function get_care_plan_items($care_plan_id)
    {
        $prefix = $this->db->dbprefix;
        return $this->db
            ->select('cpi.*, p.ctitle AS protocol_title, p.cprotocol_code, p.ctier, p.ccategory, p.cinternal_approval, p.nis_schedulable, p.csource_ref')
            ->from('care_plan_items AS cpi')
            ->join('intervention_protocols AS p', 'p.nid = cpi.nprotocol_id', 'left')
            ->where('cpi.ncare_plan_id', (int)$care_plan_id)
            ->order_by('cpi.nid', 'ASC')
            ->get()
            ->result_array();
    }

    public function approve_and_lock_care_plan($care_plan_id, $actor_id, $actor_role, $ai_meta = array())
    {
        $plan = $this->db->where('nid', (int)$care_plan_id)->get('care_plans')->row_array();
        if (!$plan) {
            return false;
        }
        $now = date('Y-m-d H:i:s');
        $this->db->where('nid', (int)$care_plan_id)->update('care_plans', array(
            'cstatus' => 'approved',
            'nis_locked' => 1,
            'napproved_by' => (int)$actor_id,
            'dapproved_at' => $now,
        ));

        // Chỉ chuyển các item có protocol được phép lập lịch (nis_schedulable = 1) và không đang paused
        $items = $this->get_care_plan_items($care_plan_id);
        foreach ($items as $item) {
            if ((int)$item['nis_schedulable'] === 1 && $item['cstatus'] === 'draft') {
                $this->db->where('nid', (int)$item['nid'])->update('care_plan_items', array(
                    'cstatus' => 'approved',
                ));
            }
        }

        $this->log_audit(
            $actor_id,
            $actor_role,
            'approve_lock_care_plan',
            'CarePlan',
            (string)$care_plan_id,
            json_encode(array('cstatus' => $plan['cstatus'], 'nis_locked' => $plan['nis_locked'])),
            json_encode(array('cstatus' => 'approved', 'nis_locked' => 1, 'dapproved_at' => $now)),
            'Bác sĩ phê duyệt và khóa phiên bản CarePlan',
            isset($ai_meta['model_version']) ? $ai_meta['model_version'] : null,
            isset($ai_meta['prompt_version']) ? $ai_meta['prompt_version'] : null,
            'v' . $plan['nversion']
        );
        return true;
    }

    public function get_intervention_events($member_code)
    {
        return $this->db
            ->where('cmember_code', $member_code)
            ->order_by('dactual_at', 'DESC')
            ->get('intervention_events')
            ->result_array();
    }

    public function get_tasks($filters = array())
    {
        if (!empty($filters['role']) && $filters['role'] !== 'all') {
            $this->db->where('crole_target', $filters['role']);
        }
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $this->db->where('cstatus', $filters['status']);
        }
        if (!empty($filters['priority']) && $filters['priority'] !== 'all') {
            $this->db->where('cpriority', $filters['priority']);
        }
        if (!empty($filters['member_code']) && $filters['member_code'] !== 'all') {
            $this->db->where('cmember_code', $filters['member_code']);
        }
        return $this->db
            ->order_by("FIELD(cpriority, 'critical', 'high', 'medium', 'low')", '', false)
            ->order_by('ddue_at', 'ASC')
            ->get('clinical_tasks')
            ->result_array();
    }

    public function update_task_status($task_id, $status, $resolution_note, $actor_id, $actor_role)
    {
        $task = $this->db->where('nid', (int)$task_id)->get('clinical_tasks')->row_array();
        if (!$task) {
            return false;
        }
        $update = array('cstatus' => $status);
        if ($status === 'acknowledged') {
            $update['nacknowledged_by'] = (int)$actor_id;
            $update['dacknowledged_at'] = date('Y-m-d H:i:s');
        }
        if (!empty($resolution_note)) {
            $update['cresolution_note'] = $resolution_note;
        }
        $this->db->where('nid', (int)$task_id)->update('clinical_tasks', $update);

        $this->log_audit(
            $actor_id,
            $actor_role,
            'task_' . $status,
            'Task',
            (string)$task_id,
            json_encode(array('cstatus' => $task['cstatus'])),
            json_encode($update),
            'Cập nhật trạng thái Clinical Worklist'
        );
        return true;
    }

    public function get_evidence_records()
    {
        $this->db
            ->select('er.*, p.cprotocol_code, p.cversion AS current_protocol_version, p.ctitle AS protocol_title')
            ->from('evidence_records AS er')
            ->join('intervention_protocols AS p', 'p.nid = er.nimpacted_protocol_id', 'left')
            ->order_by('er.dpublished_at', 'DESC');
        return $this->db->get()->result_array();
    }

    public function update_evidence_status($evidence_id, $status, $actor_id, $actor_role)
    {
        $ev = $this->db->where('nid', (int)$evidence_id)->get('evidence_records')->row_array();
        if (!$ev) {
            return false;
        }
        $now = date('Y-m-d H:i:s');
        $this->db->where('nid', (int)$evidence_id)->update('evidence_records', array(
            'creview_status' => $status,
            'nreviewed_by' => (int)$actor_id,
            'dreviewed_at' => $now,
        ));
        $this->log_audit(
            $actor_id,
            $actor_role,
            'evidence_' . $status,
            'EvidenceRecord',
            $ev['cexternal_id'],
            json_encode(array('creview_status' => $ev['creview_status'])),
            json_encode(array('creview_status' => $status)),
            'Thẩm định bằng chứng khoa học (Living Evidence Engine)'
        );
        return true;
    }

    public function get_audit_events($limit = 20)
    {
        return $this->db
            ->order_by('nid', 'DESC')
            ->limit((int)$limit)
            ->get('audit_events')
            ->result_array();
    }

    public function log_audit($actor_id, $actor_role, $action, $entity_type, $entity_id, $before_json = null, $after_json = null, $reason = null, $model_ver = null, $prompt_ver = null, $protocol_ver = null)
    {
        $this->db->insert('audit_events', array(
            'cactor_id' => (string)$actor_id,
            'cactor_role' => (string)$actor_role,
            'caction' => (string)$action,
            'centity_type' => (string)$entity_type,
            'centity_id' => (string)$entity_id,
            'cmodel_version' => $model_ver,
            'cprompt_version' => $prompt_ver,
            'cprotocol_version' => $protocol_ver,
            'cbefore_json' => $before_json,
            'cafter_json' => $after_json,
            'creason' => $reason,
        ));
    }
}
