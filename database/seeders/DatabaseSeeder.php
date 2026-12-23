<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Северный' => 'Дмитровское ш., 32', 'Центральный' => 'ул. Садовая, 15', 'Южный' => 'Варшавское ш., 90'] as $name => $address) {
            $branches[] = Branch::firstOrCreate(['name' => $name], ['address' => $address, 'phone' => '8(495)555-12-34']);
        }
        foreach ([['Замена масла', 3500, 40], ['Диагностика двигателя', 2400, 60], ['Шиномонтаж', 2800, 50], ['Замена колодок', 4100, 90], ['Сход-развал', 3000, 60]] as [$name,$price,$duration_minutes]) {
            $services[] = Service::firstOrCreate(['name' => $name], compact('price', 'duration_minutes'));
        }
        $this->account('AutoAdmin', 'Андрей Соколов', 'admin', 'Demo2027');
        foreach (['Антон Орлов', 'Михаил Белов', 'Олег Громов', 'Денис Котов'] as $i => $name) {
            $master = $this->account('Master'.($i + 1), $name, 'master', 'Master2027');
            $master->services()->syncWithoutDetaching([$services[$i]->id, $services[$i + 1]->id]);
            $masters[] = $master;
        }
        foreach (['Илья Волков', 'Анна Миронова', 'Пётр Смирнов'] as $i => $name) {
            $clients[] = $this->account('client'.($i + 1), $name, 'client', 'Client2027');
        }
        foreach (['New', 'Assigned', 'InProgress', 'Completed'] as $i => $status) {
            $client = $clients[$i % 3];
            $car = $client->cars()->firstOrCreate(['mark' => 'Lada', 'model' => 'Vesta']);
            $client->applications()->firstOrCreate(['service_id' => $services[$i]->id], [
                'car_id' => $car->id, 'branch_id' => $branches[$i % 3]->id, 'master_id' => $i ? $masters[$i]->id : null,
                'starts_at' => today()->addDays(3 - $i)->setTime(10 + $i, 30), 'status' => $status]);
        }
    }

    private function account($login, $full_name, $role, $password)
    {
        return User::firstOrCreate(['login' => $login], compact('full_name', 'role', 'password') + ['email' => $login.'@example.test', 'phone' => '8(999)123-45-67']);
    }
}
