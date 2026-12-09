# CampusConnect – Sprint 4 Retrospective

**Review prepared:** December 9, 2026  
**Sprint:** Sprint 4 – Registration & Final Testing  
**Meeting date and attendees:** To be confirmed by the team.  
**Status:** Draft for team review.

## 1. Sprint Goal

Complete event registration, waiting-list management, automated testing, continuous integration, deployment and preparation for the final release.

## 2. What Went Well?

- Event registration and cancellation were implemented.
- Automatic waiting-list promotion was implemented.
- All 39 unit tests passed.
- HTTP and MySQL integration tests were successfully executed.
- All five Gherkin scenarios and 17 steps passed.
- Reported combined code coverage reached 98.61%, exceeding the required 80%.
- GitHub Actions CI pipeline completed successfully.
- GitHub release v1.0 was created.
- The application was deployed using InfinityFree hosting.

## 3. What Did Not Go Well?

- Initial code coverage was only 15.84%.
- HTTP integration testing initially produced HTTP 500 errors.
- Coverage library compatibility issues caused failed CI executions.
- Deployment encountered intermittent Google Safe Browsing warnings.
- Sprint activity was not recorded consistently in Jira during earlier development.
- Individual team contributions require further verification.

## 4. Lessons Learned

- Automated testing should begin earlier in development.
- Integration tests are important for verifying database operations and complete user workflows.
- Library compatibility should be checked before updating CI configurations.
- Deployment and security checks should start before the submission deadline.
- Jira tasks and sprint progress should be updated continuously.

## 5. Proposed Action Items

| Action | Proposed Owner | Target Date | Status |
|---|---|---|---|
| Maintain automated CI testing | Development Team | Dec 10, 2026 | Implemented |
| Maintain coverage above 80% | Development Team | Dec 10, 2026 | Implemented |
| Resolve deployment security warning | Development Team | Dec 10, 2026 | In Progress |
| Improve Jira progress tracking | Scrum Master | Dec 10, 2026 | In Progress |
| Collect feedback from three users | Product Owner | Dec 10, 2026 | Pending |
| Verify individual GitHub contributions | All Team Members | Dec 10, 2026 | Pending |
| Complete final project documentation | All Team Members | Dec 10, 2026 | In Progress |

## 6. Conclusion

The project achieved significant progress in functionality, automated testing and release preparation. Remaining priorities include deployment security verification, user feedback, individual contribution verification and final documentation.

The team should review and approve these findings and action items during the retrospective meeting.
