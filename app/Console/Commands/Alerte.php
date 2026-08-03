<?php
  
namespace App\Console\Commands;
  
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

use App\Mail\AlerteAssurance;
use App\Mail\AlerteVisite;
use App\Models\Alerte as Al;
  
class Alerte extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auto:alerte';
  
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Alerte automatique pour les visites techniques et assurances';
  
    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        

        $alertes = Al::where('alerte_status','Confirmed')
        ->get();

        if ($alertes->count() > 0) {
        foreach ($alertes as $alerte) {

            $origin = date_create($alerte->alerte_date);
            $target = date_create(date('Y-m-d', strtotime(date("Y-m-d"). ' + 30 days')));
            $interval = date_diff($origin, $target)->format('%a');

            $state=False;

            if($origin<$target and ($interval==30 or $interval==15 or $interval<=3))
            $state=True;

            

            if($alerte->alerte_type=="Assurance" and $state==True)
            {
                Mail::to($alerte->alerte_email)->bcc($alerte->alerte_email)->queue(new AlerteAssurance($alerte));
            }
            elseif($alerte->alerte_type=="Visite Technique"  and $state==True){
                Mail::to($alerte->alerte_email)->bcc($alerte->alerte_email)->queue(new AlerteVisite($alerte));
            }
        }
        }
  
        return 0;
    }
}