from behave import given, when, then
from client import student, db_status

@given('a student is logged in')
def logged(context):
    context.student = student(1)

@given('an event has available seats')
def available(context):
    context.event = 1

@when('the student registers for the event')
def register(context):
    assert 'Registration confirmed' in context.student.register_event(context.event)

@then('the registration status should be "{status}"')
def status(context, status):
    if status == 'registered':
        context.student.status(context.event, 'Registered ✓')
        assert db_status(context.event, 1) == ['registered']
    elif status == 'cancelled':
        assert db_status(context.event, 1) == ['cancelled']
        # A cancelled registration no longer appears in the dashboard or detail status.
        body = context.student.request('dashboard.php')
        assert f'Test Event {context.event}' not in body
        body = context.student.request(f'event_details.php?id={context.event}')
        assert 'Registered ✓' not in body and 'event_register.php' in body
    else:
        raise AssertionError(status)

@given('a student is already registered for an event')
def already(context):
    context.student = student(1)
    context.event = 2
    assert 'Registration confirmed' in context.student.register_event(2)

@when('the student tries to register for the same event again')
def duplicate(context):
    context.response = context.student.register_event(context.event)

@then('the system should reject the duplicate registration')
def rejected(context):
    assert 'already registered' in context.response
    context.student.status(context.event, 'Registered ✓')
    assert db_status(context.event, 1) == ['registered']

@given('an event has reached its capacity')
def full(context):
    context.event=3
    assert 'Registration confirmed' in student(1).register_event(3)

@when('another student registers for the event')
def another(context):
    context.student=student(2)
    assert 'joined the waiting list' in context.student.register_event(context.event)

@then('the student\'s registration status should be "waitlisted"')
def waitlisted(context):
    context.student.status(context.event,'On waiting list')
    assert db_status(context.event, 2) == ['waitlisted']

@given('a student is registered for an event')
def registered(context):
    context.student=student(1)
    context.event=4
    assert 'Registration confirmed' in context.student.register_event(4)

@when('the student cancels the registration')
def cancel(context):
    assert 'cancelled successfully' in context.student.cancel(context.event)

@given('an event has a waiting-list student')
def waiting(context):
    context.event=5
    context.student=student(1)
    context.first=student(2)
    context.second=student(3)
    assert 'Registration confirmed' in context.student.register_event(5)
    assert 'joined the waiting list' in context.first.register_event(5)
    assert 'joined the waiting list' in context.second.register_event(5)
    context.first.status(5,'On waiting list')

@given('a registered student cancels')
def cancel_given(context):
    # The registered student initiates the cancellation in the following When step.
    context.student.status(context.event,'Registered ✓')

@when('the cancellation is processed')
def process(context):
    assert 'cancelled successfully' in context.student.cancel(context.event)

@then('the earliest waiting-list student should become registered')
def promoted(context):
    context.first.status(context.event,'Registered ✓')
    context.second.status(context.event,'On waiting list')
    assert db_status(5, 1) == ['cancelled']
    assert db_status(5, 2) == ['registered']
    assert db_status(5, 3) == ['waitlisted']
