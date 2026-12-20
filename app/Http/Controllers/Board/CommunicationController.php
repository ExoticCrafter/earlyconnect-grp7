<?php

namespace App\Http\Controllers\Board;

use App\Http\Controllers\Controller;
use App\Http\Requests\Board\BoardSettingsRequest;
use App\Http\Requests\Board\SymbolRequest;
use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

/**
 * P004 Communication Board (UC007 board setup, UC008 Child Mode).
 * Prototype: no database. The board and symbols live in the session, starting from DemoData.
 * Real build: CommunicationBoard and Symbol Eloquent models; Symbol::setDetails() fills a symbol.
 */
class CommunicationController extends Controller
{
    // ---- UC007: board setup (parent) --------------------------------------

    public function index(Request $request): View
    {
        return view('board.index', [
            'board' => $this->board($request),
            'symbolsByCategory' => $this->symbolsByCategory($request),
            'emojis' => DemoData::symbolEmojis(),
            'children' => $this->children($request),
        ]);
    }

    public function updateSettings(BoardSettingsRequest $request): RedirectResponse
    {
        $board = array_merge($this->board($request), [
            'voice' => $request->validated('voice'),
            'volume' => (int) $request->validated('volume'),
        ]);
        $request->session()->put('demo.board', $board);

        return redirect()->route('board.index')->with('status', 'Settings saved');
    }

    public function createSymbol(): View
    {
        return view('board.symbols.form', [
            'symbol' => null,
            'categories' => DemoData::symbolCategories(),
            'emojis' => DemoData::symbolEmojis(),
        ]);
    }

    public function saveNewSymbol(SymbolRequest $request): RedirectResponse
    {
        $symbols = $this->symbols($request);

        $symbols[] = $this->setDetails([
            'symbolID' => collect($symbols)->max('symbolID') + 1,
            'boardID' => $this->board($request)['boardID'],
        ], $request);
        $request->session()->put('demo.symbols', $symbols);

        return redirect()->route('board.index')->with('status', 'Symbol added.');
    }

    public function editSymbol(Request $request, int $symbolID): View
    {
        return view('board.symbols.form', [
            'symbol' => $this->findSymbol($request, $symbolID),
            'categories' => DemoData::symbolCategories(),
            'emojis' => DemoData::symbolEmojis(),
        ]);
    }

    public function updateSymbol(SymbolRequest $request, int $symbolID): RedirectResponse
    {
        $this->findSymbol($request, $symbolID); // 404 if it is not on this parent's board

        $symbols = array_map(function (array $symbol) use ($request, $symbolID) {
            return $symbol['symbolID'] === $symbolID ? $this->setDetails($symbol, $request) : $symbol;
        }, $this->symbols($request));
        $request->session()->put('demo.symbols', $symbols);

        return redirect()->route('board.index')->with('status', 'Symbol updated.');
    }

    public function deleteSymbol(Request $request, int $symbolID): RedirectResponse
    {
        $symbol = $this->findSymbol($request, $symbolID);

        $symbols = array_values(array_filter(
            $this->symbols($request),
            fn (array $s) => $s['symbolID'] !== $symbolID
        ));
        $request->session()->put('demo.symbols', $symbols);

        return redirect()->route('board.index')->with('status', '"'.$symbol['label'].'" removed from the board.');
    }

    // ---- UC008: Child Mode -------------------------------------------------

    public function enterChildMode(Request $request): RedirectResponse
    {
        // The parent picks which child is using the board, so check-ins are saved for the right child.
        $childID = (int) $request->input('childID');
        if ($this->findChild($request, $childID) === null) {
            return redirect()->route('board.index')->with('status', 'Please choose which child is using the board.');
        }

        // Mode is a screen state, not board data (DB P2 rule 9).
        $request->session()->put('board.childMode', true);
        $request->session()->put('board.childID', $childID);

        return redirect()->route('board.child');
    }

    public function childBoard(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('board.childMode') !== true) {
            return redirect()->route('board.index');
        }

        $child = $this->findChild($request, (int) $request->session()->get('board.childID'));

        return view('board.child', [
            'board' => $this->board($request),
            'symbolsByCategory' => $this->symbolsByCategory($request),
            'child' => $child,
            'todayCheckIn' => $child ? $this->todayCheckIn($request, (int) $child['childID']) : null,
        ]);
    }

    // ---- UC008: Daily check-in ("How was your day?") ------------------------

    public function dailyCheckIn(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('board.childMode') !== true) {
            return redirect()->route('board.index');
        }

        $child = $this->findChild($request, (int) $request->session()->get('board.childID'));
        abort_if($child === null, 404);

        return view('board.checkin', [
            'child' => $child,
            'feelings' => DemoData::checkInFeelings(),
            'todayCheckIn' => $this->todayCheckIn($request, (int) $child['childID']),
        ]);
    }

    /** Saves today's check-in. One per child per day: saving again replaces today's entry. */
    public function saveDailyCheckIn(Request $request): RedirectResponse
    {
        if ($request->session()->get('board.childMode') !== true) {
            return redirect()->route('board.index');
        }

        $child = $this->findChild($request, (int) $request->session()->get('board.childID'));
        abort_if($child === null, 404);

        $data = $request->validate([
            'feeling' => ['required', 'in:'.implode(',', array_keys(DemoData::checkInFeelings()))],
            // Prototype: the drawing arrives as a PNG data URL. Real build: stored as a PNG file (drawingFile).
            'drawing' => ['nullable', 'string', 'starts_with:data:image/png;base64,', 'max:2000000'],
        ], [
            'feeling.required' => 'Pick how you feel today.',
        ]);

        $today = date('Y-m-d');
        $checkIns = array_values(array_filter(
            $this->checkIns($request),
            fn (array $c) => ! ((int) $c['childID'] === (int) $child['childID'] && $c['date'] === $today)
        ));

        $checkIns[] = [
            'checkInID' => (collect($this->checkIns($request))->max('checkInID') ?? 0) + 1,
            'childID' => (int) $child['childID'],
            'boardID' => $this->board($request)['boardID'],
            'date' => $today,
            'feeling' => $data['feeling'],
            'drawingFile' => $data['drawing'] ?? null,
        ];
        $request->session()->put('demo.checkins', $checkIns);

        return redirect()->route('board.child')->with('notice', 'Thank you! Your day is saved.');
    }

    // ---- UC007: Feelings history (parent) -----------------------------------

    public function viewFeelingsHistory(Request $request): View
    {
        $children = $this->children($request);
        $child = $this->findChild($request, (int) $request->query('child', $children[0]['childID'] ?? 0)) ?? ($children[0] ?? null);

        $month = $request->query('month', date('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        $entries = $child === null ? [] : collect($this->checkIns($request))
            ->filter(fn (array $c) => (int) $c['childID'] === (int) $child['childID'] && str_starts_with($c['date'], $month))
            ->sortByDesc('date')
            ->values()
            ->all();

        $counts = [];
        foreach (array_keys(DemoData::checkInFeelings()) as $feeling) {
            $counts[$feeling] = count(array_filter($entries, fn (array $c) => $c['feeling'] === $feeling));
        }

        return view('board.history', [
            'children' => $children,
            'child' => $child,
            'month' => $month,
            'prevMonth' => date('Y-m', strtotime($month.'-01 -1 month')),
            'nextMonth' => date('Y-m', strtotime($month.'-01 +1 month')),
            'entries' => $entries,
            'byDate' => collect($entries)->keyBy('date')->all(),
            'counts' => $counts,
            'feelings' => DemoData::checkInFeelings(),
        ]);
    }

    public function exitChildMode(Request $request): RedirectResponse
    {
        $key = 'board-exit:'.$request->session()->getId();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return redirect()->route('board.child')
                ->with('error', 'Too many wrong tries. Wait '.RateLimiter::availableIn($key).' seconds.');
        }

        // Prototype: demo password 1234. Real build: Hash::check($input, $parent->password).
        if ($request->input('password') !== DemoData::childModeExitPassword()) {
            RateLimiter::hit($key, 60);

            return redirect()->route('board.child')->with('error', 'Incorrect password');
        }

        RateLimiter::clear($key);
        $request->session()->forget(['board.childMode', 'board.childID']);

        return redirect()->route('board.index')->with('status', 'Child Mode is off.');
    }

    // ---- Helpers (prototype data lives in the session) -------------------

    /** Prototype stand-in for Symbol::setDetails(): copy the form fields onto a symbol. */
    private function setDetails(array $symbol, SymbolRequest $request): array
    {
        $symbol['label'] = $request->validated('label');
        $symbol['category'] = $request->validated('category');
        $symbol['speechText'] = $request->validated('speechText') ?: null;
        $symbol['emoji'] = $request->validated('emoji');   // real build: uploaded imageFile
        $symbol['imageFile'] = null;

        return $symbol;
    }

    private function children(Request $request): array
    {
        return $request->session()->get('demo.children', DemoData::children());
    }

    private function findChild(Request $request, int $childID): ?array
    {
        return collect($this->children($request))->first(fn (array $c) => (int) $c['childID'] === $childID);
    }

    private function checkIns(Request $request): array
    {
        return $request->session()->get('demo.checkins', DemoData::dailyCheckIns());
    }

    private function todayCheckIn(Request $request, int $childID): ?array
    {
        return collect($this->checkIns($request))
            ->first(fn (array $c) => (int) $c['childID'] === $childID && $c['date'] === date('Y-m-d'));
    }

    private function board(Request $request): array
    {
        return $request->session()->get('demo.board', DemoData::board());
    }

    private function symbols(Request $request): array
    {
        return $request->session()->get('demo.symbols', DemoData::symbols());
    }

    /** Symbols grouped by category, in the fixed category order ("How I Feel" first). */
    private function symbolsByCategory(Request $request): array
    {
        $grouped = [];
        foreach (DemoData::symbolCategories() as $category) {
            $grouped[$category] = array_values(array_filter(
                $this->symbols($request),
                fn (array $s) => $s['category'] === $category
            ));
        }

        return $grouped;
    }

    private function findSymbol(Request $request, int $symbolID): array
    {
        $boardID = $this->board($request)['boardID'];
        $symbol = collect($this->symbols($request))
            ->first(fn (array $s) => $s['symbolID'] === $symbolID && $s['boardID'] === $boardID);

        abort_if($symbol === null, 404);

        return $symbol;
    }
}
