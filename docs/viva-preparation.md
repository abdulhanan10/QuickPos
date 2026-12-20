# QuickPOS viva preparation

Both members should be able to explain the whole workflow, not only their own files.

## Website and PHP
- Why this is a landing page, not a full POS application.
- Explain responsive breakpoints, semantic HTML, navigation and CTA anchors.
- Explain why the form uses POST and server-side validation.
- Explain `trim`, required-field checks, `filter_var(..., FILTER_VALIDATE_EMAIL)` and `htmlspecialchars`.
- Explain why successful submission is simulated and no database/email service is used.

## Tests and CI
- Run `php tests/contact_validation_test.php`.
- Explain each of the four required test cases.
- Explain how `php -l` detects syntax errors.
- Explain the GitHub Actions triggers, runner, PHP setup and why a failing command fails the job.

## Jira and GitHub
- Explain Epic → Story/Task → Subtask hierarchy.
- Explain story points, acceptance criteria, priorities and sprint goals.
- Demonstrate issue key in branch, commit and PR title.
- Demonstrate the other member's review and passing CI before merge.
- Explain sprint report, burndown and retrospective using actual project data.

## Questions each member should practise
1. What is Scrum and what is the purpose of a sprint?
2. Difference between an Epic, User Story, Task and Bug?
3. What makes an acceptance criterion testable?
4. Why should features not be committed directly to main?
5. What is a Pull Request and what does a reviewer check?
6. What is Continuous Integration?
7. Difference between client-side and server-side validation?
8. How does the test script return failure to GitHub Actions?
9. How did you verify responsiveness at the required viewport widths?
10. What did you personally implement, review and learn?
