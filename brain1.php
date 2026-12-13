<!-- index.php - Main Video Call Interface -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stroke Prediction Video Call System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .video-container {
            position: relative;
            background: #000;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        #localVideo, #remoteVideo {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }
        
        #remoteVideo {
            height: 500px;
        }
        
        .video-controls {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
        }
        
        .control-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: none;
            margin: 0 10px;
            font-size: 20px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .control-btn:hover {
            transform: scale(1.1);
        }
        
        .btn-video { background: #4CAF50; color: white; }
        .btn-audio { background: #2196F3; color: white; }
        .btn-end { background: #f44336; color: white; }
        .btn-video.off { background: #666; }
        .btn-audio.off { background: #666; }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .stroke-form {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-top: 20px;
        }
        
        .risk-result {
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
        }
        
        .risk-low { background: #d4edda; color: #155724; }
        .risk-medium { background: #fff3cd; color: #856404; }
        .risk-high { background: #f8d7da; color: #721c24; }
        
        .connection-status {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            z-index: 10;
        }
        
        .status-connected { background: #4CAF50; color: white; }
        .status-connecting { background: #FFC107; color: black; }
        .status-disconnected { background: #f44336; color: white; }
        
        .user-label {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 14px;
            z-index: 10;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="text-center mb-4">
            <h1 class="text-white"><i class="fas fa-video"></i> Stroke Prediction Telemedicine</h1>
            <p class="text-white">Real-time Video Consultation with Stroke Risk Assessment</p>
        </div>

        <!-- User Role Selection -->
        <div class="row mb-4" id="roleSelection">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h4 class="mb-4">Select Your Role</h4>
                        <button class="btn btn-primary btn-lg me-3" onclick="selectRole('doctor')">
                            <i class="fas fa-user-md"></i> Doctor
                        </button>
                        <button class="btn btn-success btn-lg" onclick="selectRole('patient')">
                            <i class="fas fa-user-injured"></i> Patient
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Video Call Interface -->
        <div id="videoInterface" style="display: none;">
            <div class="row">
                <!-- Remote Video (Main) -->
                <div class="col-md-8 mb-3">
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="video-container">
                                <div class="connection-status status-disconnected" id="connectionStatus">
                                    Disconnected
                                </div>
                                <div class="user-label" id="remoteUserLabel">Waiting for connection...</div>
                                <video id="remoteVideo" autoplay playsinline></video>
                                <div class="video-controls">
                                    <button class="control-btn btn-video" id="videoBtn" onclick="toggleVideo()">
                                        <i class="fas fa-video"></i>
                                    </button>
                                    <button class="control-btn btn-audio" id="audioBtn" onclick="toggleAudio()">
                                        <i class="fas fa-microphone"></i>
                                    </button>
                                    <button class="control-btn btn-end" onclick="endCall()">
                                        <i class="fas fa-phone-slash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Local Video (Sidebar) -->
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="video-container">
                                <div class="user-label" id="localUserLabel">You</div>
                                <video id="localVideo" autoplay muted playsinline></video>
                            </div>
                        </div>
                    </div>

                    <!-- Room Info -->
                    <div class="card mt-3">
                        <div class="card-body">
                            <h5>Room Information</h5>
                            <div class="mb-2">
                                <strong>Room ID:</strong>
                                <input type="text" class="form-control" id="roomId" placeholder="Enter Room ID">
                            </div>
                            <button class="btn btn-primary w-100" id="joinBtn" onclick="joinRoom()">
                                <i class="fas fa-sign-in-alt"></i> Join Room
                            </button>
                            <div class="mt-2 text-center">
                                <small class="text-muted" id="currentRole"></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stroke Assessment Form (Doctor Only) -->
            <div id="strokeAssessment" style="display: none;">
                <div class="stroke-form">
                    <h4 class="mb-4"><i class="fas fa-brain"></i> Stroke Risk Assessment Form</h4>
                    <form id="strokeForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Age</label>
                                <input type="number" class="form-control" name="age" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender</label>
                                <select class="form-select" name="gender" required>
                                    <option value="">Select</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Blood Pressure (Systolic)</label>
                                <input type="number" class="form-control" name="bp_systolic" placeholder="e.g., 120" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Blood Pressure (Diastolic)</label>
                                <input type="number" class="form-control" name="bp_diastolic" placeholder="e.g., 80" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Cholesterol Level (mg/dL)</label>
                                <input type="number" class="form-control" name="cholesterol" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Blood Sugar Level (mg/dL)</label>
                                <input type="number" class="form-control" name="blood_sugar" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Smoking</label>
                                <select class="form-select" name="smoking" required>
                                    <option value="no">No</option>
                                    <option value="yes">Yes</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Diabetes</label>
                                <select class="form-select" name="diabetes" required>
                                    <option value="no">No</option>
                                    <option value="yes">Yes</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Heart Disease</label>
                                <select class="form-select" name="heart_disease" required>
                                    <option value="no">No</option>
                                    <option value="yes">Yes</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Symptoms</label>
                                <textarea class="form-control" name="symptoms" rows="3" placeholder="Describe any symptoms..."></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-calculator"></i> Calculate Stroke Risk
                        </button>
                    </form>
                    <div id="riskResult"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Additional PHP files needed: -->

<!-- calculate_risk.php -->
<?php
/*
<?php
header('Content-Type: application/json');

// Get form data
$age = intval($_POST['age']);
$gender = $_POST['gender'];
$bp_systolic = intval($_POST['bp_systolic']);
$bp_diastolic = intval($_POST['bp_diastolic']);
$cholesterol = intval($_POST['cholesterol']);
$blood_sugar = intval($_POST['blood_sugar']);
$smoking = $_POST['smoking'];
$diabetes = $_POST['diabetes'];
$heart_disease = $_POST['heart_disease'];
$symptoms = $_POST['symptoms'];

// Calculate risk score
$risk_score = 0;

// Age factor
if ($age > 65) $risk_score += 20;
elseif ($age > 55) $risk_score += 15;
elseif ($age > 45) $risk_score += 10;

// Gender factor
if ($gender === 'male') $risk_score += 5;

// Blood pressure
if ($bp_systolic > 140 || $bp_diastolic > 90) $risk_score += 15;
elseif ($bp_systolic > 130 || $bp_diastolic > 85) $risk_score += 10;

// Cholesterol
if ($cholesterol > 240) $risk_score += 15;
elseif ($cholesterol > 200) $risk_score += 10;

// Blood sugar
if ($blood_sugar > 126) $risk_score += 15;
elseif ($blood_sugar > 100) $risk_score += 10;

// Risk factors
if ($smoking === 'yes') $risk_score += 10;
if ($diabetes === 'yes') $risk_score += 15;
if ($heart_disease === 'yes') $risk_score += 20;

// Generate recommendation
if ($risk_score < 30) {
    $recommendation = "Low risk. Maintain healthy lifestyle and regular check-ups.";
} elseif ($risk_score < 60) {
    $recommendation = "Medium risk. Lifestyle modifications recommended. Consult regularly.";
} else {
    $recommendation = "High risk. Immediate medical attention and treatment plan required.";
}

// Save to database (optional)
$conn = new mysqli('localhost', 'root', '', 'stroke_prediction');
if (!$conn->connect_error) {
    $stmt = $conn->prepare("INSERT INTO assessments (age, gender, bp_systolic, bp_diastolic, cholesterol, blood_sugar, smoking, diabetes, heart_disease, symptoms, risk_score, assessment_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("isiiiissssi", $age, $gender, $bp_systolic, $bp_diastolic, $cholesterol, $blood_sugar, $smoking, $diabetes, $heart_disease, $symptoms, $risk_score);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

echo json_encode([
    'risk_score' => $risk_score,
    'recommendation' => $recommendation,
    'status' => 'success'
]);
?>
*/

/* signaling.php */
<?php
/*
<?php
header('Content-Type: application/json');

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Store signaling data in database or session
session_start();

$type = $input['type'];
$roomId = $input['roomId'];
$userRole = $input['userRole'];

// Simple file-based signaling (for demo - use WebSocket in production)
$signaling_file = "signaling_data_{$roomId}.json";

if ($type === 'offer' || $type === 'answer') {
    $data = [
        'type' => $type,
        'sdp' => $input['offer'] ?? $input['answer'],
        'userRole' => $userRole,
        'timestamp' => time()
    ];
    file_put_contents($signaling_file, json_encode($data));
} elseif ($type === 'ice-candidate') {
    $candidates_file = "candidates_{$roomId}.json";
    $candidates = file_exists($candidates_file) ? json_decode(file_get_contents($candidates_file), true) : [];
    $candidates[] = [
        'candidate' => $input['candidate'],
        'userRole' => $userRole,
        'timestamp' => time()
    ];
    file_put_contents($candidates_file, json_encode($candidates));
}

echo json_encode(['status' => 'success', 'message' => 'Signaling data stored']);
?>
*/

/* database.sql - Database schema */
/*
CREATE DATABASE IF NOT EXISTS stroke_prediction;

USE stroke_prediction;

CREATE TABLE IF NOT EXISTS assessments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    age INT NOT NULL,
    gender VARCHAR(10) NOT NULL,
    bp_systolic INT NOT NULL,
    bp_diastolic INT NOT NULL,
    cholesterol INT NOT NULL,
    blood_sugar INT NOT NULL,
    smoking VARCHAR(3) NOT NULL,
    diabetes VARCHAR(3) NOT NULL,
    heart_disease VARCHAR(3) NOT NULL,
    symptoms TEXT,
    risk_score INT NOT NULL,
    assessment_date DATETIME NOT NULL,
    INDEX(assessment_date)
);

CREATE TABLE IF NOT EXISTS video_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_id VARCHAR(50) NOT NULL,
    doctor_id INT,
    patient_id INT,
    start_time DATETIME NOT NULL,
    end_time DATETIME,
    status VARCHAR(20) DEFAULT 'active',
    INDEX(room_id)
);
*/
-->
    
    <script>
        let localStream;
        let remoteStream;
        let peerConnection;
        let userRole = '';
        let roomId = '';
        let isVideoEnabled = true;
        let isAudioEnabled = true;

        // WebRTC Configuration
        const configuration = {
            iceServers: [
                { urls: 'stun:stun.l.google.com:19302' },
                { urls: 'stun:stun1.l.google.com:19302' }
            ]
        };

        // Select user role
        function selectRole(role) {
            userRole = role;
            document.getElementById('roleSelection').style.display = 'none';
            document.getElementById('videoInterface').style.display = 'block';
            document.getElementById('currentRole').textContent = `Role: ${role.charAt(0).toUpperCase() + role.slice(1)}`;
            document.getElementById('localUserLabel').textContent = `You (${role.charAt(0).toUpperCase() + role.slice(1)})`;
            
            if (role === 'doctor') {
                document.getElementById('strokeAssessment').style.display = 'block';
            }
            
            initializeMedia();
        }

        // Initialize media devices
        async function initializeMedia() {
            try {
                localStream = await navigator.mediaDevices.getUserMedia({
                    video: true,
                    audio: true
                });
                document.getElementById('localVideo').srcObject = localStream;
            } catch (error) {
                console.error('Error accessing media devices:', error);
                alert('Error accessing camera/microphone. Please check permissions.');
            }
        }

        // Join room
        async function joinRoom() {
            roomId = document.getElementById('roomId').value.trim();
            if (!roomId) {
                alert('Please enter a Room ID');
                return;
            }

            document.getElementById('joinBtn').disabled = true;
            document.getElementById('connectionStatus').textContent = 'Connecting...';
            document.getElementById('connectionStatus').className = 'connection-status status-connecting';

            // Create peer connection
            peerConnection = new RTCPeerConnection(configuration);

            // Add local stream tracks to peer connection
            localStream.getTracks().forEach(track => {
                peerConnection.addTrack(track, localStream);
            });

            // Handle incoming tracks
            peerConnection.ontrack = (event) => {
                if (!remoteStream) {
                    remoteStream = new MediaStream();
                    document.getElementById('remoteVideo').srcObject = remoteStream;
                }
                remoteStream.addTrack(event.track);
                document.getElementById('connectionStatus').textContent = 'Connected';
                document.getElementById('connectionStatus').className = 'connection-status status-connected';
                document.getElementById('remoteUserLabel').textContent = userRole === 'doctor' ? 'Patient' : 'Doctor';
            };

            // Handle ICE candidates
            peerConnection.onicecandidate = (event) => {
                if (event.candidate) {
                    sendSignalingMessage({
                        type: 'ice-candidate',
                        candidate: event.candidate,
                        roomId: roomId,
                        userRole: userRole
                    });
                }
            };

            // Create and send offer (simplified - in production use WebSocket signaling)
            if (userRole === 'doctor') {
                const offer = await peerConnection.createOffer();
                await peerConnection.setLocalDescription(offer);
                sendSignalingMessage({
                    type: 'offer',
                    offer: offer,
                    roomId: roomId,
                    userRole: userRole
                });
            }

            // Simulate connection for demo
            setTimeout(() => {
                document.getElementById('connectionStatus').textContent = 'Connected';
                document.getElementById('connectionStatus').className = 'connection-status status-connected';
                document.getElementById('remoteUserLabel').textContent = userRole === 'doctor' ? 'Patient' : 'Doctor';
            }, 2000);
        }

        // Send signaling message (placeholder - needs WebSocket server)
        function sendSignalingMessage(message) {
            // In production, send via WebSocket to signaling server
            console.log('Signaling message:', message);
            
            // Simulate with AJAX to PHP backend
            $.ajax({
                url: 'signaling.php',
                method: 'POST',
                data: JSON.stringify(message),
                contentType: 'application/json',
                success: function(response) {
                    console.log('Signaling response:', response);
                }
            });
        }

        // Toggle video
        function toggleVideo() {
            isVideoEnabled = !isVideoEnabled;
            localStream.getVideoTracks()[0].enabled = isVideoEnabled;
            
            const videoBtn = document.getElementById('videoBtn');
            if (isVideoEnabled) {
                videoBtn.classList.remove('off');
                videoBtn.innerHTML = '<i class="fas fa-video"></i>';
            } else {
                videoBtn.classList.add('off');
                videoBtn.innerHTML = '<i class="fas fa-video-slash"></i>';
            }
        }

        // Toggle audio
        function toggleAudio() {
            isAudioEnabled = !isAudioEnabled;
            localStream.getAudioTracks()[0].enabled = isAudioEnabled;
            
            const audioBtn = document.getElementById('audioBtn');
            if (isAudioEnabled) {
                audioBtn.classList.remove('off');
                audioBtn.innerHTML = '<i class="fas fa-microphone"></i>';
            } else {
                audioBtn.classList.add('off');
                audioBtn.innerHTML = '<i class="fas fa-microphone-slash"></i>';
            }
        }

        // End call
        function endCall() {
            if (localStream) {
                localStream.getTracks().forEach(track => track.stop());
            }
            if (peerConnection) {
                peerConnection.close();
            }
            
            document.getElementById('connectionStatus').textContent = 'Disconnected';
            document.getElementById('connectionStatus').className = 'connection-status status-disconnected';
            document.getElementById('joinBtn').disabled = false;
            
            location.reload();
        }

        // Stroke Risk Assessment Form
        $('#strokeForm').on('submit', function(e) {
            e.preventDefault();
            
            const formData = $(this).serialize();
            
            $.ajax({
                url: 'calculate_risk.php',
                method: 'POST',
                data: formData,
                success: function(response) {
                    const data = JSON.parse(response);
                    displayRiskResult(data);
                },
                error: function() {
                    alert('Error calculating stroke risk');
                }
            });
        });

        // Display risk result
        function displayRiskResult(data) {
            let riskClass = '';
            let riskText = '';
            
            if (data.risk_score < 30) {
                riskClass = 'risk-low';
                riskText = 'Low Risk';
            } else if (data.risk_score < 60) {
                riskClass = 'risk-medium';
                riskText = 'Medium Risk';
            } else {
                riskClass = 'risk-high';
                riskText = 'High Risk';
            }
            
            const resultHtml = `
                <div class="risk-result ${riskClass}">
                    <i class="fas fa-heartbeat"></i> Stroke Risk: ${riskText}
                    <br>
                    <small>Risk Score: ${data.risk_score}%</small>
                    <br>
                    <small>${data.recommendation}</small>
                </div>
            `;
            
            $('#riskResult').html(resultHtml);
        }
    </script>
</body>
</html>