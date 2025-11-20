<?php

namespace App\Console\Commands;

use App\Mail\TestEmailWithEmbeddedImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendTestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:test-email {email : The recipient email address}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test email with embedded image to verify mail failover behavior';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $recipientEmail = $this->argument('email');

        $this->info("Sending test email to: {$recipientEmail}");
        $this->info('Mail configuration: Failover (Mailgun -> Mailtrap)');
        $this->newLine();

        try {
            Mail::to($recipientEmail)->send(new TestEmailWithEmbeddedImage());

            $this->components->success('Email sent successfully!');
            $this->newLine();

            return  self::SUCCESS;
        } catch (\Exception $e) {
            $this->components->error('Failed to send email!');
            $this->error("Error: {$e->getMessage()}");
            $this->newLine();

            return self::FAILURE;
        }
    }
}
