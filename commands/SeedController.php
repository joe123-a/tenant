<?php

namespace app\commands;

use app\models\LandlordSubscription;
use app\models\User;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\helpers\Console;

class SeedController extends Controller
{
    public function actionInit()
    {
        $auth = Yii::$app->authManager;

        // Superadmin
        $admin = User::findOne(['phone' => '+256700000001']);
        if (!$admin) {
            $admin = new User();
            $admin->name = 'RentFlow Admin';
            $admin->email = 'admin@rentflow.ug';
            $admin->phone = '+256700000001';
            $admin->role = User::ROLE_SUPERADMIN;
            $admin->setPassword('admin123');
            $admin->generateAuthKey();
            $admin->save(false);
            $this->stdout("Created superadmin: +256700000001 / admin123\n", Console::FG_GREEN);
        }

        if (!$auth->getAssignment('superadmin', $admin->id)) {
            $auth->assign($auth->getRole('superadmin'), $admin->id);
        }

        // Demo landlord
        $landlord = User::findOne(['phone' => '+256700000002']);
        if (!$landlord) {
            $landlord = new User();
            $landlord->name = 'Demo Landlord';
            $landlord->email = 'landlord@rentflow.ug';
            $landlord->phone = '+256700000002';
            $landlord->role = User::ROLE_LANDLORD;
            $landlord->setPassword('landlord123');
            $landlord->generateAuthKey();
            $landlord->save(false);

            $sub = new LandlordSubscription();
            $sub->landlord_id = $landlord->id;
            $sub->plan = 'pro';
            $sub->price_ugx = 250000;
            $sub->max_units = 50;
            $sub->start_date = date('Y-m-d');
            $sub->status = 'active';
            $sub->created_at = time();
            $sub->save(false);

            $this->stdout("Created landlord: +256700000002 / landlord123\n", Console::FG_GREEN);
        }

        if (!$auth->getAssignment('landlord', $landlord->id)) {
            $auth->assign($auth->getRole('landlord'), $landlord->id);
        }

        // Demo property with units
        if (!\app\models\Property::find()->where(['owner_id' => $landlord->id])->exists()) {
            $property = new \app\models\Property();
            $property->owner_id = $landlord->id;
            $property->name = 'Sunrise Apartments';
            $property->address = 'Plot 12, Ntinda Road';
            $property->city = 'Kampala';
            $property->description = 'Modern residential apartments in Ntinda.';
            $property->save(false);

            foreach ([
                ['A1', 850000, 'occupied'],
                ['A2', 850000, 'vacant'],
                ['B1', 1200000, 'occupied'],
                ['B2', 1200000, 'vacant'],
            ] as [$num, $rent, $status]) {
                $unit = new \app\models\Unit();
                $unit->property_id = $property->id;
                $unit->unit_number = $num;
                $unit->rent_amount = $rent;
                $unit->status = $status;
                $unit->bedrooms = 2;
                $unit->save(false);
            }
            $property->updateTotalUnits();
            $this->stdout("Created demo property with 4 units.\n", Console::FG_GREEN);
        }

        // Demo tenant (customer) — logs into Tenant Portal
        $tenantUser = User::findOne(['phone' => '+256700000003']);
        if (!$tenantUser) {
            $tenantUser = new User();
            $tenantUser->name = 'Jane Nakato';
            $tenantUser->email = 'jane@example.com';
            $tenantUser->phone = '+256700000003';
            $tenantUser->role = User::ROLE_TENANT;
            $tenantUser->setPassword('tenant123');
            $tenantUser->generateAuthKey();
            $tenantUser->save(false);

            $tenant = new \app\models\Tenant();
            $tenant->user_id = $tenantUser->id;
            $tenant->national_id = 'CM12345678';
            $tenant->emergency_contact_name = 'John Nakato';
            $tenant->emergency_contact_phone = '+256700000099';
            $tenant->save(false);

            $auth->assign($auth->getRole('tenant'), $tenantUser->id);

            $unit = \app\models\Unit::find()->joinWith('property')
                ->where(['{{%properties}}.owner_id' => $landlord->id, '{{%units}}.unit_number' => 'A1'])
                ->one();

            if ($unit) {
                $lease = new \app\models\Lease();
                $lease->unit_id = $unit->id;
                $lease->tenant_id = $tenant->id;
                $lease->start_date = date('Y-m-01', strtotime('-2 months'));
                $lease->end_date = date('Y-m-d', strtotime('+10 months'));
                $lease->monthly_rent = $unit->rent_amount;
                $lease->rent_due_day = 5;
                $lease->status = 'active';
                $lease->save(false);

                $unit->status = 'occupied';
                $unit->save(false);

                $payment = new \app\models\Payment();
                $payment->lease_id = $lease->id;
                $payment->tenant_id = $tenant->id;
                $payment->amount = $lease->monthly_rent;
                $payment->due_date = date('Y-m-05');
                $payment->month_for = date('Y-m');
                $payment->status = 'pending';
                $payment->save(false);
            }

            $this->stdout("Created tenant (customer): +256700000003 / tenant123 → Portal\n", Console::FG_GREEN);
        }

        $this->stdout("Seed complete.\n", Console::FG_GREEN);
        return ExitCode::OK;
    }
}
