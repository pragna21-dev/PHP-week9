<?php
// 1. A Ticket class with properties for subject, priority, status and a created date. 
// A constructor, and a method returning a one-line summary
class Ticket
{
    public $subject;
    public $priority;
    public $status;
    public $created_date;
    public function __construct($subject, $priority, $status, $created_date)
    {
        $this->subject = $subject;
        $this->priority = $priority;
        $this->status = $status;
        $this->created_date = $created_date;
    }
    public function displayTicket()
    {
        echo "This Subject is " . $this->subject . " and priority is " . $this->priority . " and Status is " . $this->status . " and Created at " . $this->created_date . "\n";
    }
}
$tickit1 = new Ticket("abc", "high", "pending", "2026-12-23");
$tickit1->displayTicket();
// This Subject is abc and priority is high and Status is pending and Created at 2026-12-23
// ----------------------------------------2------------------------------------------------------
// An Agent class. A ticket can be assigned to an agent. Model that relationship in plain PHP objects
//use HAs-A independant
class Agent
{
    private $agent_name;
    private $agent_id;
    private $tickets = [];

    public function __construct($id, $name)
    {
        $this->agent_id = $id;
        $this->agent_name = $name;
    }
    public function assignTicket($ticketsList)
    {
        foreach ($ticketsList as $ticket) {
            $this->tickets[] = $ticket;
        }
    }
    public function display()
    {
        // echo "Agent Name is : " . $this->agent_name . "\n";
        foreach ($this->tickets as $ticket) {
            echo "Agent:  "  . $this->agent_name . " Ticket :" . $ticket->subject . " - " . $ticket->priority . " - " . $ticket->status . " - " . $ticket->created_date . "\n";
        }
    }
    public function getOpenTicketsCount()
    {
        $open_Ticket_Count = array_reduce($this->tickets, function ($count, $tick) {
            if ($tick->status == 'open') {
                $count++;
            };
            return $count;
        }, 0);

        return $open_Ticket_Count;
    }
    public function getGroupByPriority()
    {
        $priority_tickets = array_reduce($this->tickets, function ($groups, $ticket) {
            $groups[$ticket->priority][] = $ticket;
            return  $groups;
        }, []);
        return  $priority_tickets;
    }
}

//agent obj
$agent = new Agent(101, 'Pragna');
$tickets = [
    new Ticket("Ticket 1", "high", "pending", "2026-12-23"),
    new Ticket("Ticket 2", "low", "open", "2026-12-20"),
    new Ticket("Ticket 3", "medium", "closed", "2026-12-18"),
    new Ticket("Ticket 4", "high", "open", "2026-12-21"),
    new Ticket("Ticket 5", "low", "pending", "2026-12-15"),
    new Ticket("Ticket 6", "medium", "open", "2026-12-19"),
    new Ticket("Ticket 7", "high", "closed", "2026-12-17"),
    new Ticket("Ticket 8", "low", "open", "2026-12-22"),
    new Ticket("Ticket 9", "medium", "pending", "2026-12-16"),
    new Ticket("Ticket 10", "high", "open", "2026-12-14"),
    new Ticket("Ticket 11", "low", "closed", "2026-12-13"),
    new Ticket("Ticket 12", "medium", "open", "2026-12-12"),
    new Ticket("Ticket 13", "high", "pending", "2026-12-11"),
    new Ticket("Ticket 14", "low", "open", "2026-12-10"),
    new Ticket("Ticket 15", "medium", "closed", "2026-12-09"),
    new Ticket("Ticket 16", "high", "open", "2026-12-08"),
    new Ticket("Ticket 17", "low", "pending", "2026-12-07"),
    new Ticket("Ticket 18", "medium", "open", "2026-12-06"),
    new Ticket("Ticket 19", "high", "closed", "2026-12-05"),
    new Ticket("Ticket 20", "low", "open", "2026-12-04"),
];
// $agent->assignTicket($tickit1); //1 tickit assign
$agent->assignTicket($tickets); //20 tickit assign
$agent->display();

//4.1 count open tickets
$open_tickit_count = $agent->getOpenTicketsCount();
echo "\nopen ticket count : $open_tickit_count " . "\n";

//4.2 group them by priority,
$group_priority = $agent->getGroupByPriority();
foreach ($group_priority as $priority => $ticketsGroup) {
    echo "Priority: " . $priority . "\n";
    foreach ($ticketsGroup as $group_record) {
        echo "\t" . $group_record->subject . "\n";
    }
}
//4.3 sort by created date.
usort($tickets, function ($a, $b) {
    return $sorted = strtotime($b->created_date) - strtotime($a->created_date);
});
foreach ($tickets as $tickit_element) {
    echo $tickit_element->subject . "\t " . $tickit_element->priority . "\t " . $tickit_element->created_date  . "\n";
}
//5.Compare == and === on ten given pairs. Predict each result before running it, then run and explain any you got wrong.
// var_dump(5 == "5"); //true
// var_dump(5 === "5"); //bool(false)
// var_dump(0 == false); //true
// var_dump(1 === true); //bool(false)
// var_dump(0 == ""); //bool(false)
// var_dump(null == ""); //bool(true)
// var_dump(null === ""); //bool(false)
// var_dump(null == 0); //bool(true)
// var_dump(null === 0); //bool(false)
// var_dump("10" === 10); //bool(false)
var_dump("10" == "1e1"); //bool(true)
var_dump("10" === "1e1"); //bool(false) "1e1" → scientific notation → (1 * 10^1 = 10)

//3.An abstract Notification class with two children, EmailNotification and SmsNotification,
//  each implementing send() differently. Call both through the parent type.
//Four Pillars of OOP :Encapsulation,Inheritance,,Polymorphism,
//Abstraction(Abstract class->only abstract method must be implement,interface->(must be implement all method))
abstract class Notification
{
    abstract public function send();
}
class EmailNotification extends Notification
{
    public function send()
    {
        echo "\nemail Notification";
    }
}
class SmsNotification extends Notification
{
    public function send()
    {
        echo "\nsms Notification";
    }
};

$notification = new EmailNotification();
$notification->send();  //override Runtime polymorphysm
$notification = new SmsNotification();
$notification->send();  //override Runtime polymorphysm
