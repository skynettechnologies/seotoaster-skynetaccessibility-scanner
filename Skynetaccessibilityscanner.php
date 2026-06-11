<?php

//set_include_path(implode(PATH_SEPARATOR, array(
//	dirname(__FILE__) . '/system/classes/dbtables',
//	dirname(__FILE__) . '/system/classes/mappers',
//	dirname(__FILE__) . '/system/classes/models',
//    get_include_path()
//)));

class Skynetaccessibilityscanner extends Tools_Plugins_Abstract {

	private $_pageUrl = null;

    const SKYNETACCESSIBILITYSCANNER_SECURE_TOKEN = 'Skynetaccessibilityscanner';

	public function  __construct($options, $seotoasterData) {
		parent::__construct($options, $seotoasterData);

        $this->_layout = new Zend_Layout();
        $this->_layout->setLayoutPath(Zend_Layout::getMvcInstance()->getLayoutPath());

        if(($scriptPaths = Zend_Layout::getMvcInstance()->getView()->getScriptPaths()) !== false) {
            $this->_view->setScriptPath($scriptPaths);
        }
        $this->_view->addScriptPath(__DIR__ . '/views/');
    }

    /**
     * @throws Zend_Gdata_App_HttpException
     * @throws Zend_Gdata_App_AuthException
     */
    public function beforeController(){
        $token = $this->_request->getParam('token');
        if($token != null){
           $this->_sessionHelper->sessionToken = Zend_Gdata_AuthSub::getAuthSubSessionToken($token);
           if(isset($this->_sessionHelper->urlSiteUtube)){
              $url = $this->_sessionHelper->urlSiteUtube;
              unset($this->_sessionHelper->urlSiteUtube);
              $this->_redirector->gotoUrl($url);
           }
        }
    }

    public function skynetaccessibilityscannerConfigAction(){
        if(Tools_Security_Acl::isAllowed(Tools_Security_Acl::RESOURCE_PLUGINS)){
            $username = $this->_sessionHelper->getCurrentUser()->getFullName();
            $email = $this->_sessionHelper->getCurrentUser()->getEmail();
            $this->_view->username = $username;
            $this->_view->email = $email;
            $this->_view->translator = $this->_translator;
            $this->_layout->content = $this->_view->render('skynetaccessibilityscannerConfig.phtml');
            echo $this->_layout->render();
        }
    }
    public function saveConfigAction() {
        if (Tools_Security_Acl::isAllowed(Tools_Security_Acl::RESOURCE_PLUGINS)) {
            // Retrieve parameters from the request
            $username = trim($this->_request->getParam('username'));
            $email= trim($this->_request->getParam('email'));
            $secureToken = $this->_request->getParam(Tools_System_Tools::CSRF_SECURE_TOKEN, false);

            // Validate CSRF Token
            $tokenValid = Tools_System_Tools::validateToken($secureToken, self::SKYNETACCESSIBILITYSCANNER_SECURE_TOKEN);
            if (!$tokenValid) {
                $this->_responseHelper->fail('Invalid CSRF token');
                return;
            }
            // Prepare configuration data to be saved
            $configData = [
                'username' => $username,
                'email' => $email,
            ];
            $configFilePath = __DIR__ . '/config.ini';
            $iniContent = "";
            foreach ($configData as $key => $value) {
                $iniContent .= "{$key} = \"{$value}\"\n";
            }
            // Save the configuration to the INI file
            if (file_put_contents($configFilePath, $iniContent)) {
                $this->_responseHelper->success('Configuration saved successfully!');
            } else {
                $this->_responseHelper->fail('Failed to save configuration.');
            }
        }
    }
    
    private function getPluginByName($pluginName) {
        Zend_Loader::loadClass('Application_Model_Mappers_PluginMapper');
        return Application_Model_Mappers_PluginMapper::getInstance()->findByName($pluginName);
    }
    
    
    public function afterController() {
    $controller = Zend_Controller_Front::getInstance()->getRequest()->getControllerName();

    if ($controller === 'backend' || $this->_request->isXmlHttpRequest()) {
        return; // Skip backend or AJAX
    }

    $user = $this->_sessionHelper->getCurrentUser();
    $role = $user ? $user->getRoleId() : null;

    $plugin = $this->getPluginByName('skynetaccessibilityscanner');


}


    

}

