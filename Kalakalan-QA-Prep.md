# Kalakalan Q&A prep

The rubric weights functionality at 40%, code at 30%, UI at 20%, and the
presentation at 10%. Instructors usually ask in that order: first "does it
work", then "show me how", then "what would you fix". The questions below are
grouped the same way.

Answer shape: give the direct answer, one reason, one example, then stop.
A 20-second answer sounds confident. A two-minute answer sounds unsure.

---

## The eight you will almost certainly get

### 1. Why did you choose this project?

**Say:** "In our purok, good material gets thrown out while junk shops and
schools are looking for the same things. The usual channel is a Facebook post
that disappears after a day. I wanted one board where the listing stays until
someone claims it, and where the handover is recorded."

**If they push:** "The waste problem is real, but the part I could actually
build in one semester is the matching step."

### 2. Walk me through the claim flow.

**Say:** "A resident posts an item, either as a donation or with a price. The
first person to request it, or buy it, takes it off the board and proposes a
pickup time. The owner sees who asked, then accepts or declines. If accepted,
the claimer confirms the pickup, and the owner completes the listing. Only then
does the weight count."

**If they push:** "Declining puts it back to available. The claimer can also
cancel before the handover."

### 3. What happens if two people claim at the same time?

**Say:** "The claim runs inside a database transaction. It locks the listing
row, then checks the status again before writing. The second request sees that
the item is no longer available and gets a message instead of a duplicate
claim."

**If they push:** "The test suite has a regression test for this. Before the
fix, both requests could pass the status check and the last write won."

### 4. What if the claimer never shows up?

**Say:** "The owner releases the claim. That clears the old pickup confirmation
and puts the listing back to available, so the next claimer starts clean."

**If they push:** "That stale timestamp was one of the two bugs I fixed. The
next claimer used to inherit it."

### 5. How is the diverted weight computed?

**Say:** "Only completed listings measured in kilograms count, and only after
the claimer confirms pickup. It is a scope on the Listing model, and the home
page and admin dashboard both read from it."

**If they push:** "I did not sum pieces or sacks as kilos. That would inflate
the number. A table and a sack of bottles are not the same measure."

### 6. Who are your users, and did you test it with them?

**Say:** "Residents, junk shops, schools and NGOs, and the barangay admin. I
tested every role with seeded accounts and walked the full flow in the browser.
I have not run it with real residents yet. A pilot in one purok is the next
step."

**If they push:** "I would watch three residents post and one junk shop claim,
then ask what confused them."

Do not claim user testing you did not do. "Not yet" is a good answer here.

### 7. What was the hardest part?

**Say:** "The claim race. Two users could load the same listing and both send a
request before either one saved. I moved the claim into a transaction with a
row lock and a second status check. The other one was a stale pickup
confirmation that survived a release."

**If they push:** "Both fixes have regression tests. The suite is 122 tests and
299 assertions."

### 8. What would you improve?

**Say:** "Auto-expiry for an owner who never answers. Right now a request can sit
on a listing forever. After that, in-app chat, because the handover still moves
to Messenger."

**If they push:** "I would also add a barangay filter before adding more
features. The board only makes sense at one community's scale."

---

## Technical follow-ups

### 9. Why Laravel?

**Say:** "It gives me authentication, email verification, password reset,
validation, migrations, Eloquent, and a test runner in one framework. I did not
have to build login or CSRF by hand, so the time went into the claim flow."

### 10. Explain your database.

**Say:** "Users and listings. A listing has `user_id` for the owner and
`claimed_by` for the claimer. `claimed_by` is nullable and becomes null if that
account is deleted, while the owner's listings cascade. Each listing also has a
`listing_type` of donation or sale and a nullable `price`, which is cleared when
the listing is a donation. I indexed category plus status, type plus status,
status alone, and `claimed_by`, because those are the filters and the claim
lookup."

**If they push:** "Quantity is `decimal(8,2)` and price is `decimal(10,2)`, so
weights and pesos do not lose precision."

### 11. Where is your validation?

**Say:** "In form requests. `StoreListingRequest` covers title, category,
quantity, condition, description, location, contact, the photo, and the listing
type. A sale needs a price above zero, and switching the type back to donation
clears the price in the controller. The photo must be a JPEG, PNG, or WebP under
4 MB. `ClaimListingRequest` requires a pickup time in the future."

**If they push:** "Categories, units, and conditions come from
`config/kalakalan.php`, so the rules and the dropdowns cannot drift apart."

### 12. Can a user edit or delete someone else's listing?

**Say:** "No. `ListingPolicy` checks ownership for update and delete, and the
same check is repeated in the controller for the claim actions. Admin routes
sit behind a separate gate."

**If they push:** "I test the 403 path, not just the happy path."

### 13. Why SQLite? What happens with concurrent writes?

**Say:** "SQLite needs no server, so the demo runs from one file. It locks the
whole database on write, which is fine for one barangay but not for several
staff encoding at once. For deployment I would move to MySQL."

**If they push:** "`lockForUpdate` is a no-op on SQLite because the file lock
already serializes writes. On MySQL it locks the row, which is the behavior the
code is written for."

### 14. What did you test?

**Say:** "Feature tests for the claim lifecycle, the donation and sale rules, the
type filter, registration and verification, admin exports, and the listing
filters. The suite is 122 tests and 299 assertions. The two bugs I fixed each
have a regression test that fails without the fix."

### 15. How do notifications work?

**Say:** "They are Laravel database notifications, queued. A claim, an
acceptance, and a completion each notify the other side. The bell in the header
shows unread counts."

**If they push:** "They need a queue worker. Without `queue:work` the
notification stays in the jobs table. That is a deployment step, not a code
bug."

### 16. What about security?

**Say:** "Passwords are hashed, every form has CSRF protection, and Blade
escapes user content. Queries go through Eloquent bindings. Email verification
links are signed and rate limited. Claim, login, and registration have their own
rate limits."

**If they push:** "The only raw HTML output is a hard-coded array of step
descriptions on the How it Works page. No user input goes through it."

---

## UI and usability

### 17. How did you make it accessible?

**Say:** "Lighthouse gave 100 for accessibility and best practices. Inputs have
labels, focus outlines are visible, colors pass contrast, and the board works
with the keyboard. SEO scored 80 because there is no meta description yet."

### 18. Why does it look like a noticeboard?

**Say:** "The app is about materials moving between neighbors, so I used kraft
paper, ink borders, and stamps like CLAIMED and PICKED UP. The status is
readable without opening the card."

### 19. Does it work on a phone?

**Say:** "Yes. The nav collapses, the cards stack, and the filters scroll
sideways. I checked it at phone width in the browser."

### 20. Why can I not see the contact details?

**Say:** "They are hidden until the owner accepts a request. Before that, the
card only says the contact stays hidden. That protects both sides from
strangers messaging them about an item that may already be gone."

---

## The price option

### 21. Why did you add a price?

**Say:** "The first version was donations only, and that was the gap a junk shop
would hit straight away. A shop does not want a handout, it wants to buy scrap by
the kilo and resell it. If the board cannot carry a price, the shop has no reason
to open it. Now every listing is either a donation or a sale, and the card says
which one before you open anything."

**If they push:** "The claim flow did not change. A sale goes through the same
request, accept, confirm, complete steps, so the row lock and the release path
still apply to it."

### 22. How does payment work?

**Say:** "In cash, when they meet. Both sides see the agreed price, and the app
records it, but it never touches the money. The listing page tells the buyer to
pay on pickup and never in advance."

**If they push:** "The price is the total for the listing, not a per kilo rate. A
per kilo rate needs a final weighing, and then the recorded total depends on a
scale I cannot verify."

---

## Limits and next steps

### 23. How would you support more than one barangay?

**Say:** "Add a barangays table and a `barangay_id` on users and listings, then
scope every query to the current barangay. The schema change is small. The
filtering and the admin views are the work."

### 24. What if a listing is fake or unsafe?

**Say:** "Only verified accounts can post, admins can remove listings, and every
page carries the PAALALA reminder to meet in public and inspect the item. I did
not build identity verification. That is a barangay policy decision."

### 25. Why not add chat or online payments?

**Say:** "Chat would duplicate Messenger, which people already use. A listing can
carry a price now, but the money still changes hands in cash at the pickup. I did
not put cards or e-wallets inside the app, because that brings fees, refunds, and
disputes, and none of it is testable in one semester. The part that needs a
record is the handover."

### 26. What is the weakest part of the system?

**Say:** "The single-request model. One person can hold a listing while the
owner decides, and there is no expiry. A queue of requests per listing would be
fairer, but it complicates the owner's decision screen."

---

## Curveballs

### 27. Show me a piece of code you are proud of.

Open `ListingController::claim()`. Point at four things: the ownership check,
`DB::transaction`, `lockForUpdate`, and the status check inside the transaction.
Then say what the second request gets: a readable message, not a 500.

### 28. Which part did you write yourself?

Describe your process honestly. If you used an AI assistant, say so and add what
you can do without it: explain any route, change a validation rule, write a
test, and trace the claim flow. Then offer to open the policy or the test file.
Confidence here is about understanding, not about claiming you typed every line.

### 29. If you had two more weeks?

Pick two, not five: auto-expiry for stale requests, and a barangay-scoped board.
Then say what you would measure: how many posts get claimed, and how many
claimed items get confirmed.

### 30. Why should this get a 5?

**Say:** "The core flow works end to end, including the race and the release
path. The code is split into controllers, form requests, a policy, and scopes,
and the suite covers the failure cases. The interface was checked at phone
width and passes accessibility. I can explain any part of it."

Do not list every feature. Point at the rubric.

---

## Demo checklist

Run these before you present, in this order.

1. `cd` into the project and `php artisan serve`.
2. Start `php artisan queue:work` in a second terminal, or do not promise live
   notifications during the demo.
3. Open two browser profiles: one resident (`nena@example.com`), one junk shop
   (`junkshop@example.com`). Password is `password`.
4. Have one available donation ready to claim, and one available sale listing
   ready to buy. Do not use the one that is already claimed.
5. Keep the admin tab open on `jave@gmail.com` if you plan to show exports.
6. Do not demo email verification. `MAIL_MAILER=log`, so the email goes to
   `storage/logs/laravel.log`. Use verified accounts instead.
7. After the demo, reset the data if you need a clean board:
   `php artisan migrate:fresh --seed`.

## Three numbers to remember

- 122 tests, 299 assertions.
- 5 claims per minute per user.
- 9 material categories, 4 units (kg, pcs, sack, box).

## Three files to be ready to open

- `app/Http/Controllers/ListingController.php` for the claim flow.
- `app/Policies/ListingPolicy.php` for authorization.
- `tests/Feature/ClaimRequestTest.php` for the regression tests.

## If you do not know the answer

Say: "I did not implement that. If I did, I would start by ___." Then stop.
Guessing loudly is worse than naming the gap and the next step.
