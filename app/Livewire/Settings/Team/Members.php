<?php
namespace App\Livewire\Settings\Team;

use App\Models\Team;
use App\Models\User;
use App\Notifications\TeamInvitation;
use App\Notifications\TeamInvitationNewUser;
use Flux;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Members extends Component
{
    public Team $team;
    public $email;
    public $name;
    public $role = 'member';

    public function mount(Team $team)
    {
        $this->team = $team;
    }

    public function inviteMember()
    {
        // \Log::info('inviteMember method called.');

        try {
            // Validate the inputs
            $validatedData = $this->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'role' => 'required|string|in:owner,member', // Ensure the role is valid
            ]);

            // \Log::info('Validation passed:', $validatedData);

            // Check if the user already exists
            $user = User::where('email', $validatedData['email'])->first();

            if ($user) {
                // \Log::info('User exists:', ['user_id' => $user->id]);

                // Check if the user is already a member of the team
                if ($this->team->members->contains($user->id)) {
                    // \Log::warning('User is already a member of the team.', ['user_id' => $user->id]);
                    Flux::toast(
                        heading: 'Can not add user',
                        text: 'This user is already a member of the team.',
                        variant: 'warning'
                    );
                    session()->flash('error', 'This user is already a member of the team.');
                    return;
                }

                // If the user exists but is not a member, attach them to the team with the specified role
                $this->team->members()->attach($user->id, ['role' => $validatedData['role']]);
                // \Log::info('User attached to the team.', ['user_id' => $user->id, 'role' => $validatedData['role']]);

                // Send a notification about the invitation
                $user->notify(new TeamInvitation($this->team));
                // \Log::info('Invitation notification sent to existing user.', ['user_id' => $user->id]);

                session()->flash('success', 'User invited successfully!');
                Flux::toast(
                    heading: 'Added User!',
                    text: 'You have successfully added a new team member.',
                    variant: 'success',
                );
            } else {
                // \Log::info('User does not exist. Creating a new user.', ['email' => $validatedData['email']]);

                // If the user does not exist, create a new user
                $newUser = User::create([
                    'name' => $validatedData['name'], // Store the name
                    'email' => $validatedData['email'],
                    'password' => bcrypt(str()->random(16)), // Generate a random password
                ]);

                // \Log::info('New user created.', ['user_id' => $newUser->id]);

                // Attach the new user to the team with the specified role
                $this->team->members()->attach($newUser->id, ['role' => $validatedData['role']]);
                // \Log::info('New user attached to the team.', ['user_id' => $newUser->id, 'role' => $validatedData['role']]);

                // Send a notification about the invitation with a link to reset their password
                $newUser->notify(new TeamInvitationNewUser($this->team));
                // \Log::info('Invitation notification sent to new user.', ['user_id' => $newUser->id]);

                session()->flash('success', 'New user created and invited successfully!');
                Flux::toast(
                    heading: 'Added User!',
                    text: 'You have successfully added a new team member.',
                    variant: 'success'
                );
            }

            // Reset the input fields
            $this->reset(['email', 'name', 'role']);
            // \Log::info('Input fields reset.');

            // Refresh the team's members list
            $this->team->refresh();
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Log validation errors
            \Log::error('Validation failed:', $e->errors());

            // Flash validation errors to the session
            session()->flash('error', 'Validation failed. Please check the input fields.');
        }
    }

    public function removeMember(User $user)
    {
        $this->team->members()->detach($user);

        session()->flash('success', 'Member removed successfully!');
    }

    public function render()
    {
        return view('livewire.settings.team.members', [
            'members' => $this->team->members,
        ]);
    }
}
