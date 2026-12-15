<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Http\Requests\Account\ChildRequest;
use App\Http\Requests\Account\ParentProfileRequest;
use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    // ---- Parent profile -------------------------------------------------

    public function editParent(Request $request): View
    {
        return view('account.profile.edit', ['parent' => $this->parent($request)]);
    }

    public function updateParent(ParentProfileRequest $request): RedirectResponse
    {
        $parent = $this->parent($request);
        $parent['fullName'] = $request->validated('fullName');
        $parent['phoneNumber'] = $request->validated('phoneNumber');
        $parent['address'] = $request->validated('address');
        $parent['educationLevel'] = $request->validated('educationLevel');
        $request->session()->put('demo.parent', $parent);

        return redirect()->route('account.profile.edit')->with('status', 'Profile updated.');
    }

    // ---- Child profiles -------------------------------------------------

    public function indexChildren(Request $request): View
    {
        return view('account.children.index', ['children' => $this->children($request)]);
    }

    public function createChild(): View
    {
        return view('account.children.form', ['child' => null]);
    }

    public function storeChild(ChildRequest $request): RedirectResponse
    {
        $children = $this->children($request);
        $nextID = collect($children)->max('childID') + 1;

        $children[] = [
            'childID' => $nextID,
            'parentID' => $this->parent($request)['parentID'],
            'fullName' => $request->validated('fullName'),
            'gender' => $request->validated('gender'),
            'dateOfBirth' => $request->validated('dateOfBirth'),
        ];
        $request->session()->put('demo.children', $children);

        return redirect()->route('account.children.index')->with('status', 'Child profile added.');
    }

    public function editChild(Request $request, int $childID): View
    {
        return view('account.children.form', ['child' => $this->findChild($request, $childID)]);
    }

    public function updateChild(ChildRequest $request, int $childID): RedirectResponse
    {
        $this->findChild($request, $childID); // 404 if it is not this parent's child

        $children = array_map(function (array $child) use ($request, $childID) {
            return $child['childID'] === $childID
                ? array_merge($child, $request->validated())
                : $child;
        }, $this->children($request));
        $request->session()->put('demo.children', $children);

        return redirect()->route('account.children.index')->with('status', 'Child profile updated.');
    }

    public function destroyChild(Request $request, int $childID): RedirectResponse
    {
        $child = $this->findChild($request, $childID); // 404 if it is not this parent's child

        $children = array_values(array_filter(
            $this->children($request),
            fn (array $c) => $c['childID'] !== $childID
        ));
        $request->session()->put('demo.children', $children);

        return redirect()->route('account.children.index')
            ->with('status', $child['fullName'].'\'s profile was deleted.');
    }

    // ---- Helpers (prototype data lives in the session) ------------------

    private function parent(Request $request): array
    {
        return $request->session()->get('demo.parent', DemoData::parent());
    }

    private function children(Request $request): array
    {
        return $request->session()->get('demo.children', DemoData::children());
    }

    // Ownership check: a child must be in the logged-in parent's family.
    private function findChild(Request $request, int $childID): array
    {
        $parentID = $this->parent($request)['parentID'];

        foreach ($this->children($request) as $child) {
            if ($child['childID'] === $childID && $child['parentID'] === $parentID) {
                return $child;
            }
        }

        abort(404);
    }
}
