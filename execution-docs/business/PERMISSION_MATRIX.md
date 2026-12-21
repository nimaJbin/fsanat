# Permission Matrix

Document ID: BUS-PERMISSION-MATRIX
Status: Accepted
Version: 0.2
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/systems/AUTH_AND_PERMISSION_SYSTEM.md
Dependencies: ROLE_MATRIX.md
Next Documents: ../systems/AUTH_SYSTEM.md, ../qa/ACCEPTANCE_CRITERIA.md

Purpose: map roles to permitted storefront and admin actions.

| Action | Guest | Customer | Admin | Owner | Operator |
|---|---|---|---|---|---|
| Browse catalog | Yes | Yes | Yes | Yes | Yes |
| Use session cart | Yes | Yes | Yes | Yes | Yes |
| Place order | No | Yes | No | No | No |
| View own orders | No | Yes | No | No | No |
| Manage orders | No | No | Yes | Yes | Yes |
| Manage products | No | No | Yes | Yes | Yes |
| Manage brands/categories | No | No | Yes | Yes | No |

Rule: protected routes enforce these boundaries with middleware and policies; gaps require an accepted matrix change first.
