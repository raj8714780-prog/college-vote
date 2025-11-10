<?php
namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    public function show(Election $election) {
        $candidates = $election->candidates()->orderBy('name')->get();
        return view('vote.ballot', compact('election','candidates'));
    }

    public function store(Request $request, Election $election) {
        $data = $request->validate([
            'student_id'   => 'required|string|max:50',
            'candidate_id' => 'required|exists:candidates,id',
        ]);

        if (Vote::where('election_id',$election->id)->where('student_id',$data['student_id'])->exists()) {
            return back()->withErrors(['student_id' => 'You have already voted.'])->withInput();
        }

        $candidateOk = Candidate::where('id',$data['candidate_id'])
                        ->where('election_id',$election->id)->exists();
        abort_unless($candidateOk, 422, 'Invalid candidate.');

        Vote::create([
            'election_id'  => $election->id,
            'candidate_id' => $data['candidate_id'],
            'student_id'   => $data['student_id'],
            'cast_at'      => now(),
        ]);

        return redirect()->route('vote.thanks', $election)->with('ok','Vote recorded!');
    }

    public function thanks(Election $election) {
        $tally = Vote::where('election_id',$election->id)
            ->selectRaw('candidate_id, COUNT(*) as votes')
            ->groupBy('candidate_id')->pluck('votes','candidate_id');

        $candidates = $election->candidates()->get()->map(function($c) use ($tally){
            $c->votes = $tally[$c->id] ?? 0;
            return $c;
        });

        return view('vote.thanks', compact('election','candidates'));
    }
}
