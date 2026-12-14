<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Clinical Rules Engine (Deterministic - No LLM)
 * Chạy 100% động trên dữ liệu thực của từng thành viên (không hard-code mã hồ sơ).
 */
class Clinical_rules_engine
{
    public function get_pathways_catalog()
    {
        return array(
            array('code' => 'metabolic_cv', 'name' => 'Metabolic & Cardiovascular', 'expected_data' => 'HbA1c, Glucose, Lipid, BP, CGM', 'sort' => 1),
            array('code' => 'liver_kidney', 'name' => 'Liver & Kidney', 'expected_data' => 'ALT, AST, eGFR, UACR', 'sort' => 2),
            array('code' => 'muscle_sarcopenia', 'name' => 'Muscle & Sarcopenia', 'expected_data' => 'BIA, sức bóp tay, chair stand, gait speed', 'sort' => 3),
            array('code' => 'immune_inflammaging', 'name' => 'Immune & Inflammaging', 'expected_data' => 'CBC, hs-CRP, IgG, dữ liệu miễn dịch', 'sort' => 4),
            array('code' => 'redox_genomic', 'name' => 'Redox & Genomic Stability', 'expected_data' => 'Biểu sinh, Vitamin D, dấu ấn nghiên cứu', 'sort' => 5),
            array('code' => 'joint_bone', 'name' => 'Joint & Bone', 'expected_data' => 'MRI, DEXA, đau, chức năng vận động', 'sort' => 6),
            array('code' => 'brain', 'name' => 'Brain', 'expected_data' => 'Nhận thức, triệu chứng, MRI, BrainSee', 'sort' => 7),
            array('code' => 'sleep', 'name' => 'Sleep', 'expected_data' => 'Triệu chứng, chất lượng ngủ, OSA, thiết bị đeo', 'sort' => 8),
            array('code' => 'gut_microbiome', 'name' => 'Gut & Microbiome', 'expected_data' => 'Triệu chứng, AMILI, dữ liệu sau can thiệp', 'sort' => 9),
            array('code' => 'skin', 'name' => 'Skin', 'expected_data' => 'Khám da, ảnh và triệu chứng', 'sort' => 10),
            array('code' => 'hair', 'name' => 'Hair', 'expected_data' => 'Tình trạng rụng tóc, ảnh, khám da đầu', 'sort' => 11),
            array('code' => 'womens_health', 'name' => "Women's Health", 'expected_data' => 'Nội tiết, mãn kinh, triệu chứng, tiền sử', 'sort' => 12),
        );
    }

    public function compare_observations($observations)
    {
        $grouped = array();
        $predictions = array();

        foreach ($observations as $obs) {
            if ($obs['cmeasurement_type'] === 'prediction') {
                $predictions[] = $obs;
                continue;
            }
            $code = $obs['ccode'];
            if (!isset($grouped[$code])) {
                $grouped[$code] = array();
            }
            $grouped[$code][] = $obs;
        }

        $comparisons = array();
        foreach ($grouped as $code => $items) {
            usort($items, function ($a, $b) {
                return strcmp($a['dobserved_at'], $b['dobserved_at']);
            });

            $count = count($items);
            $latest = $items[$count - 1];
            $prev = $count >= 2 ? $items[$count - 2] : null;

            $delta = null;
            $delta_pct = null;
            $unit_mismatch = false;

            if ($prev !== null && $prev['fvalue'] !== null && $latest['fvalue'] !== null) {
                if ($prev['cunit'] === $latest['cunit']) {
                    $delta = round((float)$latest['fvalue'] - (float)$prev['fvalue'], 4);
                    if ((float)$prev['fvalue'] != 0.0) {
                        $delta_pct = round(($delta / (float)$prev['fvalue']) * 100, 1);
                    }
                } else {
                    $unit_mismatch = true;
                }
            }

            $rule_note = $this->derive_biomarker_rule_note($code, $prev, $latest, $grouped, $predictions);

            $comparisons[] = array(
                'ccode' => $code,
                'cname' => $latest['cname'],
                'cpathway_code' => $latest['cpathway_code'],
                'cunit' => $latest['cunit'],
                'cmethod' => $latest['cmethod'],
                'cmeasurement_type' => $latest['cmeasurement_type'],
                'prev_value' => $prev ? (float)$prev['fvalue'] : null,
                'prev_date' => $prev ? $prev['dobserved_at'] : null,
                'prev_label' => $prev ? $prev['ctimepoint_label'] : null,
                'latest_value' => $latest['fvalue'] !== null ? (float)$latest['fvalue'] : null,
                'latest_date' => $latest['dobserved_at'],
                'latest_label' => $latest['ctimepoint_label'],
                'cref_low' => $latest['cref_low'] !== null ? (float)$latest['cref_low'] : null,
                'cref_high' => $latest['cref_high'] !== null ? (float)$latest['cref_high'] : null,
                'cflag' => $latest['cflag'],
                'cverification_status' => $latest['cverification_status'],
                'csource_id' => $latest['csource_id'],
                'nsource_page' => $latest['nsource_page'],
                'delta' => $delta,
                'delta_pct' => $delta_pct,
                'unit_mismatch' => $unit_mismatch,
                'rule_note' => $rule_note,
            );
        }

        return array(
            'comparisons' => $comparisons,
            'predictions' => $predictions,
        );
    }

    private function derive_biomarker_rule_note($code, $prev, $latest, $grouped, $predictions)
    {
        if ($code === 'HBA1C') {
            $hba1c_up = $prev && ((float)$latest['fvalue'] > (float)$prev['fvalue']);
            $homa_down = false;
            if (isset($grouped['HOMA_IR']) && count($grouped['HOMA_IR']) >= 2) {
                $homa = $grouped['HOMA_IR'];
                $homa_down = (float)$homa[count($homa) - 1]['fvalue'] < (float)$homa[0]['fvalue'];
            }
            if ($hba1c_up && $homa_down) {
                return 'Ưu tiên kiểm soát đường huyết: HbA1c tăng nhưng HOMA-IR giảm — KHÔNG kết luận đã hết đề kháng insulin; gợi ý đánh giá bài tiết insulin (C-peptide) và biến động glucose sau ăn (CGM).';
            }
            if ((float)$latest['fvalue'] >= 6.5) {
                return 'Vượt ngưỡng mục tiêu; ưu tiên kiểm soát đường huyết.';
            }
        }

        if ($code === 'HOMA_IR' && $prev && (float)$latest['fvalue'] < (float)$prev['fvalue']) {
            if (isset($grouped['HBA1C']) && count($grouped['HBA1C']) >= 2) {
                $hb = $grouped['HBA1C'];
                if ((float)$hb[count($hb) - 1]['fvalue'] > (float)$hb[0]['fvalue']) {
                    return 'Giảm nhưng HbA1c tăng; không kết luận đơn giản đã hết đề kháng insulin.';
                }
            }
        }

        if ($code === 'GLUCOSE' && (float)$latest['fvalue'] >= 7.0) {
            return 'Glucose đói duy trì mức cao; cần đánh giá biến động đường huyết trong ngày.';
        }

        if ($code === 'INSULIN' && $prev && (float)$latest['fvalue'] < (float)$prev['fvalue']) {
            return 'Insulin đói giảm; cần đối chiếu cùng HbA1c và Glucose.';
        }

        if ($code === 'LDL_C' && $prev && (float)$latest['fvalue'] < (float)$prev['fvalue']) {
            return 'Cải thiện so với lần đo trước.';
        }

        if ($code === 'EGFR') {
            return 'Cần đối chiếu phương pháp tính (CKD-EPI) trước khi so sánh giữa các thời điểm.';
        }

        if ($code === 'VIT_D_25OH') {
            $has_low_pred = false;
            foreach ($predictions as $p) {
                if ($p['ccode'] === 'VIT_D_PRED' && (float)$p['fvalue'] < 30) {
                    $has_low_pred = true;
                    break;
                }
            }
            if ($has_low_pred && (float)$latest['fvalue'] >= 30) {
                return 'Không mặc định thiếu: Xét nghiệm đo trực tiếp mới bình thường, ưu tiên hơn báo cáo dự báo biểu sinh cũ.';
            }
        }

        if ($latest['cflag'] === 'critical') {
            return 'Cảnh báo mức độ nguy cấp/ưu tiên cao, cần bác sĩ rà soát ngay.';
        }
        if ($latest['cflag'] === 'high' || $latest['cflag'] === 'low') {
            return 'Ngoài khoảng tham chiếu (' . $latest['cref_low'] . '–' . $latest['cref_high'] . ').';
        }

        return 'Trong khoảng tham chiếu bình thường.';
    }

    /**
     * Đánh giá 12 Clinical Pathways 100% động dựa trên dữ liệu thực tế của thành viên
     */
    public function evaluate_12_pathways($member, $observations, $documents, $medications, $intervention_events)
    {
        $catalog = $this->get_pathways_catalog();
        $obs_by_pathway = array();
        foreach ($observations as $o) {
            $pw = $o['cpathway_code'];
            if (!isset($obs_by_pathway[$pw])) {
                $obs_by_pathway[$pw] = array();
            }
            $obs_by_pathway[$pw][] = $o;
        }

        $unreadable_docs = array();
        foreach ($documents as $doc) {
            if ($doc['cparse_status'] === 'unreadable') {
                $unreadable_docs[] = $doc['csource_id'];
            }
        }

        $tpe_missing_docs = array();
        foreach ($intervention_events as $ev) {
            if ((int)$ev['chas_checklist'] === 1 && (int)$ev['chas_completion_record'] === 0) {
                $tpe_missing_docs[] = $ev['ctitle'];
            }
        }

        $med_warnings = array();
        $med_sources = array();
        foreach ($medications as $med) {
            if (!empty($med['cwarning_flag'])) {
                $med_warnings[] = $med['cmedication_name'] . ' (' . $med['cstatus'] . ')';
            }
        }

        $results = array();
        foreach ($catalog as $pw) {
            $code = $pw['code'];
            $pw_obs = isset($obs_by_pathway[$code]) ? $obs_by_pathway[$code] : array();

            $color = 'gray';
            $problem = 'Chưa có dữ liệu đo trực tiếp';
            $reason = 'Thiếu hồ sơ đầu vào cho nhóm ' . $pw['name'];
            $missing = $pw['expected_data'];
            $sources = array();
            $action = 'Thu thập dữ liệu nền nếu phù hợp mục tiêu thành viên';

            if ($code === 'womens_health' && isset($member['cgender']) && mb_strtolower($member['cgender']) === 'nam') {
                $color = 'na';
                $problem = 'Không áp dụng (N/A)';
                $reason = 'Thành viên giới tính Nam';
                $missing = 'Không yêu cầu';
                $action = 'Không áp dụng';
            } elseif ($code === 'immune_inflammaging' && !empty($tpe_missing_docs)) {
                $color = 'yellow';
                $problem = 'Thiếu biên bản hoàn thành thủ thuật: ' . implode(', ', $tpe_missing_docs);
                $reason = 'Quy tắc an toàn thủ thuật: chưa đủ điều kiện ghi nhận đã thực hiện hoặc lên lịch mới.';
                $missing = 'Biên bản hoàn thành TPE, hs-CRP, CBC';
                $sources = array('TPE Checklist');
                $action = 'Yêu cầu điều dưỡng/KTV bổ sung & xác minh biên bản trước khi lập lịch mới';
            } elseif ($code === 'joint_bone' && !empty($unreadable_docs) && empty($pw_obs)) {
                $color = 'yellow';
                $problem = 'Tài liệu hình ảnh (' . implode(', ', $unreadable_docs) . ') không đọc được tự động';
                $reason = 'Không tự chẩn đoán từ ảnh scan mờ; cần kết luận đã xác minh của bác sĩ.';
                $missing = 'Kết luận DEXA/MRI đã xác minh';
                $sources = $unreadable_docs;
                $action = 'Yêu cầu nhân viên nhập kết luận xác minh từ hồ sơ gốc';
            } elseif (!empty($pw_obs)) {
                // Đánh giá động từ chỉ số thực tế thuộc pathway này
                $latest_by_code = array();
                foreach ($pw_obs as $o) {
                    if ($o['cmeasurement_type'] !== 'prediction') {
                        $latest_by_code[$o['ccode']] = $o;
                    }
                    if (!empty($o['csource_id']) && !in_array($o['csource_id'], $sources, true)) {
                        $sources[] = $o['csource_id'];
                    }
                }

                $criticals = array();
                $abnormals = array();
                $normals = array();
                foreach ($latest_by_code as $o) {
                    $label = $o['cname'] . ': ' . (float)$o['fvalue'] . ' ' . $o['cunit'];
                    if ($o['cflag'] === 'critical') {
                        $criticals[] = $label;
                    } elseif ($o['cflag'] === 'high' || $o['cflag'] === 'low') {
                        $abnormals[] = $label;
                    } else {
                        $normals[] = $label;
                    }
                }

                if (!empty($criticals) || ($code === 'metabolic_cv' && !empty($abnormals) && !empty($med_warnings))) {
                    $color = 'red';
                    $problem = implode('; ', array_merge($criticals, $abnormals));
                    if ($code === 'metabolic_cv' && !empty($med_warnings)) {
                        $problem .= '; Cần xác minh thuốc: ' . implode(', ', $med_warnings);
                    }
                    $reason = 'Có chỉ số mức ưu tiên cao/nguy cấp cần bác sĩ đánh giá và điều chỉnh kế hoạch.';
                    $missing = ($code === 'metabolic_cv') ? 'CGM 14 ngày / Glucose sau ăn / Xác nhận thuốc hiện dùng' : 'Đánh giá chuyên sâu bổ sung';
                    $action = 'Bác sĩ xem xét chỉ số bất thường, duyệt xét nghiệm bổ sung và rà soát thuốc';
                } elseif (!empty($abnormals)) {
                    $color = 'yellow';
                    $problem = implode('; ', $abnormals);
                    $reason = 'Có chỉ số ngoài khoảng tham chiếu, cần bác sĩ rà soát xu hướng.';
                    $missing = 'Theo dõi lặp lại theo lịch';
                    $action = 'Rà soát nguyên nhân và cân nhắc kiểm tra bổ sung';
                } else {
                    $color = 'green';
                    $problem = !empty($normals) ? implode('; ', $normals) : 'Các chỉ số trong giới hạn bình thường';
                    $reason = 'Các chỉ số đo trực tiếp hiện có đều nằm trong khoảng tham chiếu.';
                    $missing = 'Không thiếu dữ liệu trọng yếu hiện tại';
                    $action = 'Tiếp tục theo dõi định kỳ';
                }
            }

            $results[] = array(
                'cpathway_code' => $code,
                'cpathway_name' => $pw['name'],
                'nsort_order' => $pw['sort'],
                'cpriority_color' => $color,
                'cproblem_summary' => $problem,
                'creason' => $reason,
                'cmissing_data' => $missing,
                'cevidence_sources' => implode(', ', $sources),
                'crecommended_actions' => $action,
            );
        }

        return $results;
    }

    public function evaluate_safety_alerts($documents, $medications, $intervention_events, $protocols)
    {
        $alerts = array();

        foreach ($medications as $med) {
            if (!empty($med['cwarning_flag'])) {
                $alerts[] = array(
                    'level' => 'warning',
                    'code' => 'THUỐC',
                    'title' => 'Rà soát thuốc: ' . $med['cmedication_name'],
                    'detail' => $med['cwarning_flag'],
                );
            }
        }

        foreach ($documents as $doc) {
            if ($doc['cparse_status'] === 'unreadable') {
                $alerts[] = array(
                    'level' => 'warning',
                    'code' => 'HỒ SƠ',
                    'title' => 'Tài liệu không đọc được tự động: ' . $doc['csource_id'],
                    'detail' => $doc['creview_note'],
                );
            }
        }

        foreach ($intervention_events as $ev) {
            if ((int)$ev['chas_checklist'] === 1 && (int)$ev['chas_completion_record'] === 0) {
                $alerts[] = array(
                    'level' => 'danger',
                    'code' => 'THỦ THUẬT',
                    'title' => 'Chặn chuyển trạng thái: ' . $ev['ctitle'],
                    'detail' => 'Có checklist chuẩn bị nhưng thiếu biên bản hoàn thành; chưa ghi nhận đã thực hiện và chặn lập lịch tiếp theo.',
                );
            }
        }

        foreach ($protocols as $prot) {
            if ((int)$prot['nis_schedulable'] === 0) {
                $alerts[] = array(
                    'level' => 'info',
                    'code' => 'NGHIÊN CỨU',
                    'title' => 'Chỉ tham khảo nghiên cứu: ' . $prot['ctitle'],
                    'detail' => 'Chưa được phép lập y lệnh trực tiếp hoặc tạo lịch điều trị.',
                );
            }
        }

        return $alerts;
    }
}
