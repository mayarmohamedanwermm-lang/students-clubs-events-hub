Feature: Event registration and waiting list

  Scenario: Successful registration
    Given a student is logged in
    And an event has available seats
    When the student registers for the event
    Then the registration status should be "registered"

  Scenario: Prevent duplicate registration
    Given a student is already registered for an event
    When the student tries to register for the same event again
    Then the system should reject the duplicate registration

  Scenario: Event is full
    Given an event has reached its capacity
    When another student registers for the event
    Then the student's registration status should be "waitlisted"

  Scenario: Cancel registration
    Given a student is registered for an event
    When the student cancels the registration
    Then the registration status should be "cancelled"

  Scenario: Promote waiting list member
    Given an event has a waiting-list student
    And a registered student cancels
    When the cancellation is processed
    Then the earliest waiting-list student should become registered
