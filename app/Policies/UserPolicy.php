namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    public function view(User $user, User $patient)
    {
        // Define your logic to check if the user can view the patient's history
        return $user->role === 'doctor' && $user->id === $patient->doctor_id;
    }
}
