import unittest
from client import Client, student, PASSWORD

class WebsiteTests(unittest.TestCase):
    def test_public_pages_and_search(self):
        c = Client()
        for page, phrase in [('index.php','Find your people'),('about.php','Built by students'),('contact.php','hear from you'),('faq.php','How do I join a club?'),('clubs.php','Tech Innovators'),('events.php','Test Event 1'),('club_details.php?id=1','Log in to join'),('event_details.php?id=1','Log in to register')]:
            self.assertIn(phrase,c.request(page))
        self.assertIn('Tech Innovators',c.request('clubs.php?q=Tech'))
        self.assertIn('No clubs found',c.request('clubs.php?q=nonexistent'))
        self.assertIn('Test Event 2',c.request('events.php?search=Test+Event+2'))
        self.assertIn('No matching events found',c.request('events.php?search=nonexistent'))
        self.assertIn('Registration closed',c.request('event_details.php?id=6'))
        c.request('event_details.php?id=99999',status=404)
        c.request('club_details.php?id=99999',status=404)
        c.request('event_details.php',status=302,location='events.php')
        c.request('club_details.php',status=302,location='clubs.php')
        c.request('dashboard.php',status=302,location='login.php')
        c.request('create_event.php',status=302,location='login.php')

    def test_account_and_session(self):
        c = Client()
        Client().request('login.php', {'email':'nobody@example.test','password':'wrong'}, status=419)
        data={'name':'New Student','email':'new@example.test','password':PASSWORD}
        self.assertIn('Name is required',c.post('register.php',dict(data,name='',email='bad',password='x'),'register.php',status=200))
        c.post('register.php',data,'register.php',location='login.php')
        self.assertIn('Account created',c.request('login.php'))
        self.assertIn('already registered',c.post('register.php',data,'register.php',status=200))
        self.assertIn('Email or password is incorrect',c.post('login.php',{'email':data['email'],'password':'wrong'},'login.php',status=200))
        c.login(data['email'])
        c.request('register.php',status=302,location='dashboard.php')
        c.request('login.php',status=302,location='dashboard.php')
        c.request('logout.php',status=302,location='index.php')
        c.request('dashboard.php',status=302,location='login.php')

    def test_membership_and_access(self):
        c=student(1)
        self.assertIn('No event registrations yet',c.request('dashboard.php'))
        self.assertIn('haven\'t joined any clubs',c.request('dashboard.php'))
        c.request('create_event.php',status=403)
        c.request('club_membership.php',status=302,location='clubs.php')
        c.request('event_register.php',status=302,location='events.php')
        c.request('event_cancel.php',status=302,location='dashboard.php')
        c.request('club_membership.php',{'club_id':1,'csrf_token':'bad'},status=419)
        c.post('club_membership.php',{'club_id':0},'clubs.php',location='clubs.php')
        self.assertIn('Invalid club',c.request('clubs.php'))
        c.post('club_membership.php',{'club_id':1},'clubs.php',location='clubs.php')
        self.assertIn('Leave Club',c.request('club_details.php?id=1'))
        self.assertIn('Manage Membership',c.request('dashboard.php'))
        c.post('club_membership.php',{'club_id':1},'clubs.php',location='clubs.php')
        self.assertIn('Join Club',c.request('club_details.php?id=1'))
        c.post('club_membership.php',{'club_id':99999},'clubs.php',location='clubs.php')
        self.assertIn('Could not update club membership',c.request('clubs.php'))
        c.post('event_register.php',{'event_id':0},'clubs.php',location='events.php')
        self.assertIn('Invalid event',c.request('events.php'))
        self.assertIn('Event not found',c.register_event(99999))
        c.post('event_cancel.php',{'event_id':0},'clubs.php',location='dashboard.php')
        self.assertIn('Invalid event',c.request('dashboard.php'))
        self.assertIn('No active registration',c.cancel(1))
        self.assertIn('Registration confirmed',c.register_event(7))
        self.assertIn('Cancel Registration',c.request('dashboard.php'))
        self.assertIn('cancelled successfully',c.cancel(7))

    def test_admin_event_creation(self):
        c=Client().login('admin@example.test')
        self.assertIn('Create an event',c.request('create_event.php'))
        data={'title':'Admin Published Event','description':'Integration test event','club_id':1,'starts_at':'2099-01-01T12:00','location':'Test Hall','capacity':3}
        self.assertIn('Please complete all fields',c.post('create_event.php',dict(data,capacity=0),'create_event.php',status=200))
        c.post('create_event.php',data,'create_event.php',location='events.php')
        self.assertIn('Admin Published Event',c.request('events.php?search=Admin+Published'))

if __name__ == '__main__':
    unittest.main(verbosity=2)
