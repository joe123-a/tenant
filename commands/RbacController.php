<?php

namespace app\commands;

use app\rbac\AuthorRule;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\helpers\Console;

class RbacController extends Controller
{
    public function actionInit()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();

        $rule = new AuthorRule();
        $auth->add($rule);

        // Permissions
        $manageSystem = $auth->createPermission('manageSystem');
        $manageSystem->description = 'Full platform control';
        $auth->add($manageSystem);

        $manageLandlords = $auth->createPermission('manageLandlords');
        $manageLandlords->description = 'Manage landlord accounts';
        $auth->add($manageLandlords);
        $auth->addChild($manageSystem, $manageLandlords);

        $viewAllData = $auth->createPermission('viewAllData');
        $viewAllData->description = 'View all landlords data';
        $auth->add($viewAllData);
        $auth->addChild($manageSystem, $viewAllData);

        $manageSubscriptions = $auth->createPermission('manageSubscriptions');
        $manageSubscriptions->description = 'Manage subscriptions';
        $auth->add($manageSubscriptions);
        $auth->addChild($manageSystem, $manageSubscriptions);

        $manageOwnProperties = $auth->createPermission('manageOwnProperties');
        $manageOwnProperties->description = 'Manage own properties';
        $auth->add($manageOwnProperties);

        $createProperty = $auth->createPermission('createProperty');
        $auth->add($createProperty);
        $auth->addChild($manageOwnProperties, $createProperty);

        $updateProperty = $auth->createPermission('updateProperty');
        $auth->add($updateProperty);
        $auth->addChild($manageOwnProperties, $updateProperty);

        $deleteProperty = $auth->createPermission('deleteProperty');
        $auth->add($deleteProperty);
        $auth->addChild($manageOwnProperties, $deleteProperty);

        $manageUnits = $auth->createPermission('manageUnits');
        $auth->add($manageUnits);
        $auth->addChild($manageOwnProperties, $manageUnits);

        $manageTenants = $auth->createPermission('manageTenants');
        $auth->add($manageTenants);
        $auth->addChild($manageOwnProperties, $manageTenants);

        $manageLeases = $auth->createPermission('manageLeases');
        $auth->add($manageLeases);
        $auth->addChild($manageOwnProperties, $manageLeases);

        $viewPayments = $auth->createPermission('viewPayments');
        $auth->add($viewPayments);
        $auth->addChild($manageOwnProperties, $viewPayments);

        $recordPayment = $auth->createPermission('recordPayment');
        $auth->add($recordPayment);
        $auth->addChild($manageOwnProperties, $recordPayment);

        $viewReports = $auth->createPermission('viewReports');
        $auth->add($viewReports);
        $auth->addChild($manageOwnProperties, $viewReports);

        $manageMaintenance = $auth->createPermission('manageMaintenance');
        $auth->add($manageMaintenance);
        $auth->addChild($manageOwnProperties, $manageMaintenance);

        $manageAssignedProperties = $auth->createPermission('manageAssignedProperties');
        $manageAssignedProperties->description = 'Manage assigned properties';
        $auth->add($manageAssignedProperties);
        $auth->addChild($manageAssignedProperties, $manageUnits);
        $auth->addChild($manageAssignedProperties, $manageTenants);
        $auth->addChild($manageAssignedProperties, $manageLeases);
        $auth->addChild($manageAssignedProperties, $viewPayments);

        $viewOwnLease = $auth->createPermission('viewOwnLease');
        $auth->add($viewOwnLease);

        $makePayment = $auth->createPermission('makePayment');
        $auth->add($makePayment);
        $auth->addChild($viewOwnLease, $makePayment);

        $viewOwnPayments = $auth->createPermission('viewOwnPayments');
        $auth->add($viewOwnPayments);
        $auth->addChild($viewOwnLease, $viewOwnPayments);

        $submitMaintenanceRequest = $auth->createPermission('submitMaintenanceRequest');
        $auth->add($submitMaintenanceRequest);
        $auth->addChild($viewOwnLease, $submitMaintenanceRequest);

        // Roles
        $superadmin = $auth->createRole('superadmin');
        $auth->add($superadmin);
        $auth->addChild($superadmin, $manageSystem);

        $landlord = $auth->createRole('landlord');
        $auth->add($landlord);
        $auth->addChild($landlord, $manageOwnProperties);

        $manager = $auth->createRole('manager');
        $auth->add($manager);
        $auth->addChild($manager, $manageAssignedProperties);

        $tenant = $auth->createRole('tenant');
        $auth->add($tenant);
        $auth->addChild($tenant, $viewOwnLease);

        $this->stdout("RBAC initialized successfully.\n", Console::FG_GREEN);
        return ExitCode::OK;
    }
}
