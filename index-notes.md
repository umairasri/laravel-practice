# Day 13 notes: ownership, authorization, and indexes

## Goal
Make sure each user can only see and change their own products, and measure how an index changes the way the database finds rows.

## What I built
- Added a `user_id` column to `products`, linked to `users`. Products created before this have no owner and were deleted.
- Added edit, update, and delete routes for products, all behind `auth` middleware.
- Added `ProductPolicy` with `update` and `delete` rules: only the owner can act on a product.
- Changed the controller to save the owner on create, and to list only the current user's products.
- Added Edit and Delete buttons to the product list. Delete uses a hidden `@method('DELETE')` field and `@csrf`.

## Authorization (who is allowed to do what)
- Authentication answers "who are you?" (login).
- Authorization answers "are you allowed to do this?" (policy).
- The policy check runs in the controller with `$this->authorize()`. A failed check returns 403 and the method never runs.
- Hiding a button is not security. The controller must always check, because anyone can send a request directly.

## Ownership tests
- Second user cannot see the first user's products in the list.
- Second user gets 403 when opening the first user's edit page directly.
- Second user's delete request is refused.
- First user can edit and delete their own product.

## Indexes
- Without an index, the database reads every row to find matches (`SCAN`).
- An index is a sorted lookup for one column, so the database can jump to matching rows (`SEARCH ... USING INDEX`).
- I added `products_user_id_index` on `user_id`, because every product query filters by owner.
- With 4 rows, SQLite still scanned, because scanning a tiny table is cheaper. The plan was correct.
- With 10,000 test rows, the plan changed to use the index. Test rows were deleted afterward.

## Key ideas to remember
- Policy checks go in the controller, not the view.
- Every query that depends on the owner should have an index on the owner column.
- Read `EXPLAIN` output before and after a change, and write down what you saw.

## Open questions for my team
- Does the team use policies or another permission system (such as role checks)?
- Do the production tables have indexes on the columns our queries filter by?
