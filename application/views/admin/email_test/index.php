<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Email Configuration Test</h4>
                <p class="card-category">Test email functionality for negotiation notifications</p>
            </div>
            <div class="card-body">
                
                <!-- Email Configuration Test -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card border-info">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">📧 Email Configuration</h5>
                            </div>
                            <div class="card-body">
                                <button type="button" class="btn btn-info btn-block" onclick="testEmailConfig()">
                                    <i class="fa fa-cog"></i> Check Email Configuration
                                </button>
                                <div id="config-result" class="mt-3"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">✉️ Basic Email Test</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <input type="email" class="form-control" id="basic-test-email" 
                                           placeholder="Enter test email address" value="test@example.com">
                                </div>
                                <button type="button" class="btn btn-primary btn-block" onclick="testBasicEmail()">
                                    <i class="fa fa-paper-plane"></i> Send Basic Test Email
                                </button>
                                <div id="basic-result" class="mt-3"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Negotiation Email Templates Test -->
                <div class="row">
                    <div class="col-12">
                        <h5 class="mb-3">🎯 Negotiation Email Templates Test</h5>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0">📩 Negotiation Invitation</h6>
                            </div>
                            <div class="card-body">
                                <p class="text-muted small">Test invitation email template</p>
                                <div class="form-group">
                                    <input type="email" class="form-control form-control-sm" id="invitation-test-email" 
                                           placeholder="Test email" value="test@example.com">
                                </div>
                                <button type="button" class="btn btn-success btn-sm btn-block" onclick="testInvitationEmail()">
                                    <i class="fa fa-envelope"></i> Send Test
                                </button>
                                <div id="invitation-result" class="mt-2"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card border-warning">
                            <div class="card-header bg-warning text-white">
                                <h6 class="mb-0">🔄 New Round Notification</h6>
                            </div>
                            <div class="card-body">
                                <p class="text-muted small">Test new round email template</p>
                                <div class="form-group">
                                    <input type="email" class="form-control form-control-sm" id="round-test-email" 
                                           placeholder="Test email" value="test@example.com">
                                </div>
                                <button type="button" class="btn btn-warning btn-sm btn-block" onclick="testRoundEmail()">
                                    <i class="fa fa-refresh"></i> Send Test
                                </button>
                                <div id="round-result" class="mt-2"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card border-danger">
                            <div class="card-header bg-danger text-white">
                                <h6 class="mb-0">🏁 Negotiation Completed</h6>
                            </div>
                            <div class="card-body">
                                <p class="text-muted small">Test completion email template</p>
                                <div class="form-group">
                                    <input type="email" class="form-control form-control-sm" id="completed-test-email" 
                                           placeholder="Test email" value="test@example.com">
                                </div>
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="winner-status">
                                        <option value="true">Winner Email</option>
                                        <option value="false">Non-Winner Email</option>
                                    </select>
                                </div>
                                <button type="button" class="btn btn-danger btn-sm btn-block" onclick="testCompletedEmail()">
                                    <i class="fa fa-trophy"></i> Send Test
                                </button>
                                <div id="completed-result" class="mt-2"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Test Results Area -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">📊 Test Results & Debug Information</h5>
                            </div>
                            <div class="card-body">
                                <div id="debug-info" class="bg-light p-3" style="border-radius: 5px; min-height: 100px;">
                                    <p class="text-muted mb-0">Debug information will appear here after running tests...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Instructions -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="alert alert-info">
                            <h6><strong>📋 Testing Instructions:</strong></h6>
                            <ol class="mb-0">
                                <li><strong>Check Configuration:</strong> Verify email settings are loaded correctly</li>
                                <li><strong>Basic Test:</strong> Send a simple test email to verify SMTP connection</li>
                                <li><strong>Template Tests:</strong> Test each negotiation email template individually</li>
                                <li><strong>Update Email Settings:</strong> Modify <code>application/config/email.php</code> if tests fail</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!-- Email Configuration Info -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <h6><strong>⚙️ Email Configuration File:</strong></h6>
                            <p class="mb-1">Edit: <code>application/config/email.php</code></p>
                            <p class="mb-0">
                                <strong>Required Settings:</strong> smtp_host, smtp_user, smtp_pass, smtp_port, from_email, reply_to_email
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
function showResult(elementId, response, type = 'info') {
    const element = document.getElementById(elementId);
    const alertClass = response.status ? 'alert-success' : 'alert-danger';
    
    element.innerHTML = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            <strong>${response.status ? 'Success!' : 'Error!'}</strong> ${response.message}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    `;
    
    // Show debug info
    if (response.debug || response.config) {
        document.getElementById('debug-info').innerHTML = `
            <h6>Debug Information:</h6>
            <pre class="bg-dark text-light p-2" style="border-radius: 3px; font-size: 11px; overflow-x: auto;">${
                JSON.stringify(response.debug || response.config || response, null, 2)
            }</pre>
        `;
    }
}

function testEmailConfig() {
    const button = event.target;
    button.disabled = true;
    button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Checking...';
    
    fetch('<?= base_url('email_test/test_config') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        }
    })
    .then(response => response.json())
    .then(data => {
        showResult('config-result', data);
        button.disabled = false;
        button.innerHTML = '<i class="fa fa-cog"></i> Check Email Configuration';
    })
    .catch(error => {
        showResult('config-result', {status: false, message: 'Network error: ' + error.message});
        button.disabled = false;
        button.innerHTML = '<i class="fa fa-cog"></i> Check Email Configuration';
    });
}

function testBasicEmail() {
    const button = event.target;
    const email = document.getElementById('basic-test-email').value;
    
    if (!email) {
        alert('Please enter test email address');
        return;
    }
    
    button.disabled = true;
    button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending...';
    
    const formData = new FormData();
    formData.append('test_email', email);
    
    fetch('<?= base_url('email_test/test_basic') ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        showResult('basic-result', data);
        button.disabled = false;
        button.innerHTML = '<i class="fa fa-paper-plane"></i> Send Basic Test Email';
    })
    .catch(error => {
        showResult('basic-result', {status: false, message: 'Network error: ' + error.message});
        button.disabled = false;
        button.innerHTML = '<i class="fa fa-paper-plane"></i> Send Basic Test Email';
    });
}

function testInvitationEmail() {
    const button = event.target;
    const email = document.getElementById('invitation-test-email').value;
    
    if (!email) {
        alert('Please enter test email address');
        return;
    }
    
    button.disabled = true;
    button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending...';
    
    const formData = new FormData();
    formData.append('test_email', email);
    
    fetch('<?= base_url('email_test/test_negotiation_invitation') ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        showResult('invitation-result', data);
        button.disabled = false;
        button.innerHTML = '<i class="fa fa-envelope"></i> Send Test';
    })
    .catch(error => {
        showResult('invitation-result', {status: false, message: 'Network error: ' + error.message});
        button.disabled = false;
        button.innerHTML = '<i class="fa fa-envelope"></i> Send Test';
    });
}

function testRoundEmail() {
    const button = event.target;
    const email = document.getElementById('round-test-email').value;
    
    if (!email) {
        alert('Please enter test email address');
        return;
    }
    
    button.disabled = true;
    button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending...';
    
    const formData = new FormData();
    formData.append('test_email', email);
    
    fetch('<?= base_url('email_test/test_new_round') ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        showResult('round-result', data);
        button.disabled = false;
        button.innerHTML = '<i class="fa fa-refresh"></i> Send Test';
    })
    .catch(error => {
        showResult('round-result', {status: false, message: 'Network error: ' + error.message});
        button.disabled = false;
        button.innerHTML = '<i class="fa fa-refresh"></i> Send Test';
    });
}

function testCompletedEmail() {
    const button = event.target;
    const email = document.getElementById('completed-test-email').value;
    const isWinner = document.getElementById('winner-status').value;
    
    if (!email) {
        alert('Please enter test email address');
        return;
    }
    
    button.disabled = true;
    button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending...';
    
    const formData = new FormData();
    formData.append('test_email', email);
    formData.append('is_winner', isWinner);
    
    fetch('<?= base_url('email_test/test_completed') ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        showResult('completed-result', data);
        button.disabled = false;
        button.innerHTML = '<i class="fa fa-trophy"></i> Send Test';
    })
    .catch(error => {
        showResult('completed-result', {status: false, message: 'Network error: ' + error.message});
        button.disabled = false;
        button.innerHTML = '<i class="fa fa-trophy"></i> Send Test';
    });
}
</script>