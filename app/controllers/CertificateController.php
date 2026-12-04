<?php
/**
 * Certificate Controller
 * Publicly Verifiable Academic Credentials with Dynamic QR Code Verification
 * Routes:
 *  - GET /certificate (Verification Portal Search)
 *  - GET /certificate?code=SQI-YYYY-XXXXXXXX (Direct QR / Code Verification)
 *  - GET /certificate?id=123 (Direct Student Result Certificate)
 */

require_once APP_ROOT . '/core/Controller.php';
require_once APP_ROOT . '/models/Result.php';

class CertificateController extends Controller {
    private Result $resultModel;

    public function __construct() {
        $this->resultModel = new Result();
    }

    public function viewCertificate(): void {
        $resultId = (int) ($_GET['id'] ?? 0);
        $certCode = trim($_GET['code'] ?? '');

        // If no code and no ID provided, render the Verification Portal search page
        if (empty($certCode) && $resultId <= 0) {
            $this->view('student/certificate_verify', [
                'pageTitle'    => 'Verify Academic Credential - SMART QI',
                'searchedCode' => '',
                'errorMessage' => null
            ]);
            return;
        }

        $result = null;
        if (!empty($certCode)) {
            $result = $this->resultModel->getByCertificateId($certCode);
        } elseif ($resultId > 0) {
            $result = $this->resultModel->getById($resultId);
        }

        // If certificate code searched but not found in database
        if (!$result) {
            $this->view('student/certificate_verify', [
                'pageTitle'    => 'Certificate Not Found - SMART QI',
                'searchedCode' => $certCode,
                'errorMessage' => "The credential ID '" . htmlspecialchars($certCode) . "' could not be found in the SMART QI official certification database. Please verify the code and try again."
            ]);
            return;
        }

        // Must be passed to view certificate
        if ($result['status'] !== 'Passed') {
            Session::setFlash('error', 'Certificate is only awarded for successfully passed examinations.');
            $this->redirect('/');
            return;
        }

        // Generate certificate UID if not already present
        if (empty($result['certificate_id'])) {
            $newCertId = 'SQI-' . date('Y', strtotime($result['attempted_at'])) . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
            $db = Database::getConnection();
            $stmt = $db->prepare("UPDATE results SET certificate_id = :cid WHERE id = :id");
            $stmt->execute([':cid' => $newCertId, ':id' => $result['id']]);
            $result['certificate_id'] = $newCertId;
        }

        $this->view('student/certificate', [
            'pageTitle' => 'Certificate of Achievement - ' . htmlspecialchars($result['student_name']),
            'result'    => $result,
            'isVerifiedByCode' => !empty($certCode)
        ]);
    }
}
