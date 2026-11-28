def refund_s3(days, channel, currency='EUR'):
    return days > 30 and channel == 'web' and currency == 'EUR'
